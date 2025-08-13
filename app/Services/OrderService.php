<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\User;
use App\Models\Admin;
use App\Models\Order;
use App\Models\Coupon;
use App\Models\Address;
use App\Models\Product;
use App\Models\CartItem;
use App\Enums\OrderStatus;
use App\Services\Responder;
use Illuminate\Http\Request;
use App\Services\CartService;
use App\Services\SettingService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Resources\OrderNewResource;
use App\Notifications\OrderNotification;
use App\Http\Resources\Api\OrderResource;
use App\Notifications\NewOrderNotification;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderCancelledNotification;
use App\Services\Myfatoorah\PaymentMyfatoorahApiV2;
use App\Notifications\OrderStatusUpdateNotification;

class OrderService
{
    protected $cartService;

    public function __construct(CartService $cartService)
    {
        $this->cartService = $cartService;
    }
    /**
     * Get orders for the authenticated user
     *
     * @param User $user
     * @return \Illuminate\Database\Eloquent\Collection
     */
public function getUserOrders(User $user)
{
    return $user->orders()
        ->where('status', '!=', 'reported') 
        ->with('rating')
        ->get();
}


    /**
     * Get a specific order for the authenticated user
     *
     * @param User $user
     * @param int $orderId
     * @return Order
     */
    public function getUserOrder(User $user, int $orderId)
    {
        return $user->orders()->with([
            'items.product',
            'user',
            'address.city',
            'city',
            'paymentMethod',
            'deliveryPeriod',
            'rating',
            'report',
        ])->findOrFail($orderId);
    }

    public function orderStats(): array
    {
        $total = Order::count();

        $newOrders = Order::where('status', OrderStatus::NEW)
            ->with('user')
            ->orderBy('created_at', 'desc')
            ->get();

        $newCount = $newOrders->count();

        $inProgress = Order::whereIn('status', [
            OrderStatus::IN_PROGRESS,
        ])->count();

        $completed = Order::where('status', OrderStatus::DELIVERED)->count();

        return [
            'statics'    => [
                'total_orders'     => $total,
                'new_orders_count' => $newCount,
                'in_progress'      => $inProgress,
                'completed_orders' => $completed,
            ],
            'new_orders' => OrderResource::collection($newOrders),
        ];
    }

public function getOrdersByFilters(?string $status, ?string $search)
{
    return Order::with('user','items.product' )
        ->select([
            'id',
            'order_num',
            'created_at',
            'user_id',
            'status',
            'coupon_amount',
            'vat_amount',
            'final_total',
            'total_products',
            'deliver_price'
        ])        ->whereNot('payment_status', 'failed')
        ->when($status !== 'reported', function ($q) {
            $q->whereNot('status', 'reported');
        })
        ->when($status === 'reported', function ($q) {
            $q->where('status', 'reported')
              ->where('delivery_id', auth()->id());
        })
        ->when($status && $status !== 'reported', fn($q) => $q->where('status', $status))
        ->when($status !== OrderStatus::NEW && $status !== OrderStatus::CANCELLED, function ($q) {
            $q->where('delivery_id', auth()->id());
        })
        ->when($search, function ($q) use ($search) {
            $q->where(function ($subQuery) use ($search) {
                $subQuery->where('order_num', 'LIKE', "%{$search}%")
                         ->orWhereHas('user', fn($q2) => $q2->where('name', 'LIKE', "%{$search}%"));
            });
        })
        ->latest()
        ->get();
}


    

    




    /**
     * Create a new order from the user's cart
     *
     * @param User $user
     * @param array $data
     * @return Order|array
     * @throws \Exception
     */
public function createOrder(User $user, array $data)
{
    $cart = $this->cartService->getCart($user);

    if ($cart->items->isEmpty()) {
        return [
            'status'  => 'error',
            'message' => __('apis.cart_empty'),
        ];
    }

    // Get address if provided and ensure it belongs to the user
    $address = null;
    if (! empty($data['address_id'])) {
        $address = Address::where('user_id', $user->id)->find($data['address_id']);
        if (! $address) {
            throw new \Exception(__('apis.address_not_found'));
        }
    }

    // Start transaction
    DB::beginTransaction();

    try {
        // Create the order record
        $orderResult = $this->createOrderRecord($user, $cart, $data, $address);

        // Check if there was an error with coupon validation
        if (is_array($orderResult) && isset($orderResult['status']) && $orderResult['status'] === 'error') {
            DB::rollBack();
            return $orderResult;
        }

        // If no error, $orderResult is the Order object
        $order = $orderResult;

        // Process cart items and create order items
        $this->processCartItems($order, $cart);

        // Add initial order status
        $this->addOrderStatusHistory($order, $user, OrderStatus::NEW);

        // Handle payment based on payment method
        if ($data['payment_method_id'] != 7) {
            // Initialize MyFatoorah payment
            $paymentResult = $this->initializeMyFatoorahPayment($order, $user);
            
            if (isset($paymentResult['status']) && $paymentResult['status'] === 'error') {
                DB::rollBack();
                return $paymentResult;
            }

            // ✅ Send notification to admins
            $orderNum = $order->order_number ?? $order->id;
            $this->sendNewOrderNotificationToAdmins($orderNum, $order->id);

            // ✅ Send notification to all active delivery personnel
            $this->notifyDeliveryPersonnel($order);

            DB::commit();
            return [
                'status' => 'success',
                'message' => __('apis.order_created'),
                'payment_url' => $paymentResult['invoiceURL'],
                'order' => $order->load('items')
            ];
        }

        // ✅ Send notification to admins for other payment methods too
        $orderNum = $order->order_number ?? $order->id;
        $this->sendNewOrderNotificationToAdmins($orderNum, $order->id);

        // ✅ Send notification to all active delivery personnel
        $this->notifyDeliveryPersonnel($order);

        DB::commit();
        return [
            'status' => 'success',
            'message' => __('apis.order_created'),
            'order' => $order->load('items')
        ];

    } catch (\Throwable $e) {
        DB::rollBack();
        report($e);
        return [
            'status' => 'error',
            'message' => __('apis.order_failed'),
        ];
    }
}


    /**
     * Create the order record in the database
     *
     * @param User $user
     * @param Cart $cart
     * @param array $data
     * @param Address|null $address
     * @return Order|array
     */



     protected function sendNewOrderNotificationToAdmins($orderNum , $id): void
    {
        $message = 'يوجد طلب حجز جديد برقم #' . $orderNum;
        $admins = Admin::all();
        foreach ($admins as $admin) {
            $admin->notify(new \App\Notifications\NotifyAdmin([
                'title' => [
                    'ar' => 'طلب جديد',
                    'en' => 'New Order'
                ],
                'body' => [
                    'ar' => $message,
                    'en' => $message
                ],
                'type' => 'new_order',
                'order_id' => $id   
            ]));
        }
    }
    private function createOrderRecord(User $user, Cart $cart, array $data, ?Address $address): Order | array
    {
        // Get VAT percentage from settings
        $settings      = SettingService::appInformations(\App\Models\SiteSetting::pluck('value', 'key'));
        $vatPercentage = $cart->vat_amount;
        $deliveryAmount = $cart->deliver_price; 


        // Calculate VAT amount based on the setting
        $vatAmount = $cart->total_products * ($vatPercentage / 100);
        
        
        

        // Get coupon data from cart if applied
        $couponAmount = $cart->coupon_amount ?? 0;
        $couponId     = $cart->coupon_id;
        $couponType   = $cart->coupon_type;
        $couponValue  = $cart->coupon_value;
        $couponNum    = $cart->coupon_num;

        // Use the cart's already calculated final total (includes VAT, delivery, and coupon discount)
        $finalTotal = $cart->final_total;

        // Prepare order data
        $orderData = [
            'user_id'            => $user->id,
            'total_products'     => $cart->total_products,
            'vat_amount'         => $vatAmount,
            'deliver_price'    => $deliveryAmount, 
            'coupon_id'          => $couponId,
            'coupon_num'         => $couponNum,
            'coupon_type'        => $couponType,
            'coupon_value'       => $couponValue,
            'coupon_amount'      => $couponAmount,
            'final_total'        => $finalTotal,
            'address_id'         => $data['address_id'],
            'payment_method_id'  => isset($data['payment_method_id']) ? $data['payment_method_id'] : null,
            'delivery_period_id' => isset($data['delivery_period_id']) ? $data['delivery_period_id'] : null,
            'city_id'            => $address ? $address->city_id : (isset($data['city_id']) ? $data['city_id'] : null),
            'lat'                => $address ? $address->latitude : (isset($data['lat']) ? $data['lat'] : null),
            'lng'                => $address ? $address->longitude : (isset($data['lng']) ? $data['lng'] : null),
            'map_desc'           => isset($data['map_desc']) ? $data['map_desc'] : null,
            'notes'              => isset($data['notes']) ? $data['notes'] : null,
        ];

        return Order::create($orderData);
    }

    /**
     * Process cart items, create order items and update product stock
     *
     * @param Order $order
     * @param Cart $cart
     * @throws \Exception
     */
    private function processCartItems(Order $order, Cart $cart): void
    {
        foreach ($cart->items as $cartItem) {
            // Process each cart item
            $this->processCartItem($order, $cartItem);
        }
    }

    /**
     * Process a single cart item
     *
     * @param Order $order
     * @param CartItem $cartItem
     * @throws \Exception
     */
    private function processCartItem(Order $order, $cartItem): void
    {
        // Lock the product row to prevent race conditions
        $product = Product::where('id', $cartItem->product_id)->lockForUpdate()->first();

        if (! $product) {
            throw new \Exception(__('apis.product_not_found'));
        }

        // Check stock availability
        if ($product->stock < $cartItem->quantity) {
            throw new \Exception(__('apis.product_out_of_stock', ['product' => $product->title]));
        }

        // Create order item
        $this->createOrderItem($order, $product, $cartItem);

        // Update product stock
        $this->updateProductStock($product, $cartItem->quantity);
    }

    /**
     * Create an order item
     *
     * @param Order $order
     * @param Product $product
     * @param CartItem $cartItem
     * @return void
     */
    private function createOrderItem(Order $order, Product $product, $cartItem): void
    {
        $order->items()->create([
            'product_id'     => $product->id,
            'quantity'       => $cartItem->quantity,
            'price'          => $cartItem->price,
            'discount_price' => $cartItem->discount_price,
            'total'          => $cartItem->total,
        ]);
    }

    /**
     * Update product stock
     *
     * @param Product $product
     * @param int $quantity
     * @return void
     */
    private function updateProductStock(Product $product, int $quantity): void
    {
        $product->update([
            'stock' => $product->stock - $quantity,
        ]);
    }

    /**
     * Add order status history
     *
     * @param Order $order
     * @param User $user
     * @param string $status
     * @return void
     */
    private function addOrderStatusHistory(Order $order, User $user, string $status): void
    {
        $order->statusHistory()->create([
            'status'          => $status,
            'statusable_id'   => $user->id,
            'statusable_type' => get_class($user),
        ]);
    }

    /**
     * Cancel an order
     *
     * @param User $user
     * @param int $orderId
     * @param string|null $reason
     * @return Order
     * @throws \Exception
     */
    public function cancelOrder(User $user, int $orderId, ?string $reason = null)
    {
        $order = $user->orders()->findOrFail($orderId);

        // Check if order can be canceled
        $this->validateOrderCanBeCanceled($order);

        // Start transaction
        DB::beginTransaction();

        try {
            // Update order status to canceled
            $this->updateOrderToCanceled($order, $reason);

            // Add order status history
            $this->addOrderStatusHistory($order, $user, OrderStatus::CANCELLED);

            // Return products to stock
            $this->returnProductsToStock($order);

            // Process refund if payment was made
            // This would be implemented based on your payment gateway integration

            // ✅ Send notification to delivery person if order was assigned
            $this->notifyDeliveryPersonnelOnCancel($order);

            DB::commit();

            return $order->load('items');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * Validate that an order can be canceled
     *
     * @param Order $order
     * @throws \Exception
     */
    private function validateOrderCanBeCanceled(Order $order): void
    {
        if ($order->status != OrderStatus::NEW) {
            throw new \Exception(__('apis.order_cannot_be_canceled'));
        }
    }

    /**
     * Update order status to canceled
     *
     * @param Order $order
     * @param string|null $reason
     * @return void
     */
    private function updateOrderToCanceled(Order $order, ?string $reason): void
    {
        $order->update([
            'status' => OrderStatus::CANCELLED,
            'notes'  => $reason,
        ]);
    }

    /**
     * Return products to stock when an order is canceled
     *
     * @param Order $order
     * @return void
     */
    private function returnProductsToStock(Order $order): void
    {
        foreach ($order->items as $item) {
            $product = $item->product;
            if ($product) {
                $this->increaseProductStock($product, $item->quantity);
            }
        }
    }

    /**
     * Increase product stock
     *
     * @param Product $product
     * @param int $quantity
     * @return void
     */
    private function increaseProductStock(Product $product, int $quantity): void
    {
        $product->update([
            'stock' => $product->stock + $quantity,
        ]);
    }

    /**
     * Finish an order
     *
     * @param int $orderId
     * @return Order
     */


    /**
     * Update order status to finished
     *
     * @param Order $order
     * @return void
     */
    private function updateOrderToFinished(Order $order): void
    {
        $order->update([
            'status' => OrderStatus::DELIVERED,
        ]);
    }

    /**
     * Send notification to user about order status
     *
     * @param Order $order
     * @return void
     */
    private function sendOrderNotification(Order $order): void
    {
        $order->user->notify(new OrderNotification($order, $order->user));
    }

    /**
     * Notify all active delivery personnel about a new order
     *
     * @param Order $order
     * @return void
     */
    private function notifyDeliveryPersonnel(Order $order): void
    {
        // Get all active delivery personnel
        $deliveryPersonnel = User::where('type', 'delivery')
            ->where('active', true)
            ->where('is_blocked', false)
            ->get();

        if ($deliveryPersonnel->isNotEmpty()) {
            // Send notification to all active delivery personnel
            Notification::send($deliveryPersonnel, new NewOrderNotification($order));
        }
    }

    /**
     * Notify the assigned delivery person about order cancellation
     *
     * @param Order $order
     * @return void
     */
    private function notifyDeliveryPersonnelOnCancel(Order $order): void
    {
        // Check if order has an assigned delivery person
        if ($order->delivery_id) {
            $deliveryPerson = User::find($order->delivery_id);

            if ($deliveryPerson && $deliveryPerson->type === 'delivery') {
                // Send cancellation notification to the assigned delivery person
                $deliveryPerson->notify(new OrderCancelledNotification($order));    
            }
        }
    }

    /**
     * Update order status (except cancel)
     *
     * @param User $user
     * @param int $orderId
     * @param string $status
     * @return Order
     * @throws \Exception
     */
    public function updateOrderStatus(User $user, int $orderId, string $status)
    {
        $order = Order::find($orderId);
        
    

        // Validate the status is not CANCEL
        $this->validateStatusNotCancel($status);

        // Start transaction
        DB::beginTransaction();

        try {
            // Update the order status
            $this->setOrderStatus($order, $status);

            // Add order status history
            $this->addOrderStatusHistory($order, $user, $status);

            // Send notification to the order's user about status change
            $order->user->notify(new OrderStatusUpdateNotification($order));

            DB::commit();

            return $order->load('items');
        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

// public function updateOrderStatus(User $user, int $orderId, string $status)
// {
//     $order = Order::find($orderId);

//     if (!$order) {
//         throw new \Exception(__('apis.order_not_found'));
//     }

//     if ($order->status === 'reported' && $status !== 'reported') {
//         throw new \Exception(__('apis.reported_order_cannot_be_modified'));
//     }

// if ($order->status === 'delivered') {
//     throw new \Exception(__('apis.delivered_order_cannot_be_modified'));
// }


//     if ($order->delivery_id !== $user->id && $order->status !== 'new') {
//         throw new \Exception(__('apis.unauthorized_action'));
//     }

//     $this->validateStatusNotCancel($status);

//     DB::beginTransaction();

//     try {
//         $this->setOrderStatus($order, $status);
//         $this->addOrderStatusHistory($order, $user, $status);
//         $order->user->notify(new OrderStatusUpdateNotification($order));

//         DB::commit();

//         return $order->load('items');
//     } catch (\Exception $e) {
//         DB::rollBack();
//         throw $e;
//     }
// }



    /**
     * Validate that the status is not CANCEL
     *
     * @param string $status
     * @throws \Exception
     */
    private function validateStatusNotCancel(string $status): void
    {
        if ($status == OrderStatus::CANCELLED) {
            throw new \Exception(__('apis.cannot_use_cancel_status'));
        }
    }

    /**
     * Set the order status
     *
     * @param Order $order
     * @param string $status
     * @return void
     */
    private function setOrderStatus(Order $order, string $status): void
    {
        $order->update([
            'status' => $status,
            'delivery_id' => auth()->id()
        ]);
    }



    /**
     * Clear the cart
     *
     * @param \App\Models\Cart $cart
     * @return void
     */
    private function clearCart($cart)
    {
        $cart->items()->delete();
        $cart->update([
            'total_qty'      => 0,
            'total_products' => 0,
            'final_total'    => 0,
        ]);
    }

    /**
     * Apply coupon to the order
     *
     * @param string $couponNum
     * @param float $totalPrice
     * @return array
     */
    private function applyCoupon(string $couponNum, float $totalPrice): array
    {
        // Find the coupon
        $coupon = Coupon::where('coupon_num', $couponNum)->first();

        if (! $coupon) {
            return [
                'status'  => 'error',
                'message' => __('apis.not_avilable_coupon'),
            ];
        }

        // Check if coupon is available
        if ($coupon->status == 'closed') {
            return [
                'status'  => 'error',
                'message' => __('apis.not_avilable_coupon'),
            ];
        }

        // Check if coupon usage limit is reached
        if ($coupon->status == 'usage_end' || $coupon->use_times >= $coupon->max_use) {
            return [
                'status'  => 'error',
                'message' => __('apis.max_usa_coupon'),
            ];
        }

        // Check if coupon is expired
        if ($coupon->expire_date < now() || $coupon->status == 'expire') {
            return [
                'status'  => 'error',
                'message' => __('apis.coupon_end_at', ['date' => $coupon->expire_date ? date('d-m-Y h:i A', strtotime($coupon->expire_date)) : '']),
            ];
        }

        // Check if coupon start date is in the future
        if ($coupon->start_date > now()) {
            return [
                'status'  => 'error',
                'message' => __('apis.coupon_start_at', ['date' => $coupon->start_date ? date('d-m-Y h:i A', strtotime($coupon->start_date)) : '']),
            ];
        }

        // Calculate discount amount
        $discountAmount = 0;

        if ($coupon->type == 'ratio') {
            // Percentage discount
            $discountAmount = ($coupon->discount * $totalPrice) / 100;

            // Check if discount exceeds max discount
            if ($discountAmount > $coupon->max_discount) {
                $discountAmount = $coupon->max_discount;
            }
        } else {
            // Fixed amount discount
            $discountAmount = $coupon->discount;

            // Ensure discount doesn't exceed total price
            if ($discountAmount > $totalPrice) {
                $discountAmount = $totalPrice;
            }
        }

        // Increment coupon usage
        $coupon->increment('use_times');

        // Check if max usage reached after increment
        if ($coupon->use_times >= $coupon->max_use) {
            $coupon->update(['status' => 'usage_end']);
        }

        return [
            'status'          => 'success',
            'message'         => __('apis.disc_amount') . ' ' . $discountAmount,
            'discount_amount' => $discountAmount,
            'coupon_id'       => $coupon->id,
            'coupon_type'     => $coupon->type,
            'coupon_value'    => $coupon->discount,
        ];
    }

    /**
     * Initialize MyFatoorah payment for an order
     *
     * @param Order $order
     * @param User $user
     * @return array
     */
    private function initializeMyFatoorahPayment(Order $order, User $user)
    {
        try {
            $pay = new PaymentMyfatoorahApiV2(
                config('services.myfatoorah.token'),
                config('services.myfatoorah.test_mode', true)
            );

            // Get available payment methods
            $paymentMethods = $pay->getVendorGateways($order->final_total, config('services.myfatoorah.currency_iso'));

            // Filter for Saudi Arabia payment methods
            $saPaymentMethods = array_filter($paymentMethods, function($method) {
                return !isset($method->CountryIso) || $method->CountryIso === config('services.myfatoorah.country_iso');
            });

            if (empty($saPaymentMethods)) {
                throw new \Exception(__('apis.no_payment_methods_available'));
            }

            // Calculate total from items
            $items = $this->formatOrderItems($order);
            
            // Calculate total from items
            $totalFromItems = 0;
            foreach ($items as $item) {
                $totalFromItems += ($item['UnitPrice'] * $item['Quantity']);
            }
            
            // Round to 2 decimal places
            $totalFromItems = round($totalFromItems, 2);
            $finalTotal = round($order->final_total, 2);

            // If there's a mismatch, adjust the final total
            if (abs($totalFromItems - $finalTotal) > 0.01) {
                Log::warning('Total mismatch detected', [
                    'total_from_items' => $totalFromItems,
                    'final_total' => $finalTotal,
                    'difference' => abs($totalFromItems - $finalTotal)
                ]);
                $finalTotal = $totalFromItems;
            }

            $postFields = [
                'NotificationOption' => config('services.myfatoorah.notification_option'),
                'InvoiceValue'       => $finalTotal,
                'CustomerName'       => $user->name,
                'DisplayCurrencyIso' => config('services.myfatoorah.currency_iso'),
                'MobileCountryCode'  => config('services.myfatoorah.mobile_country_code'),
                'CustomerMobile'     => ltrim($user->phone, '0'),
                'CallBackUrl'        => route('payment.callback'),
                'ErrorUrl'           => route('payment.callback'),
                'Language'           => config('services.myfatoorah.language'),
                'CustomerReference'  => $order->id,
                'UserDefinedField'   => 'order',
                'CustomerEmail'      => $user->email,
                'InvoiceItems'       => $items,
            ];

            // Log the final payment request
            Log::info('MyFatoorah payment request', [
                'order_id' => $order->id,
                'post_fields' => $postFields,
                'total_from_items' => $totalFromItems,
                'final_total' => $finalTotal,
                'items' => $items
            ]);

            $data = $pay->getInvoiceURL($postFields);

            // Store payment information in order
            $order->update([
                'payment_id' => $data['invoiceId'],
                'payment_url' => $data['invoiceURL']
            ]);

            return [
                'status' => 'success',
                'invoiceURL' => $data['invoiceURL'],
                'invoiceId' => $data['invoiceId']
            ];

        } catch (\Exception $e) {
            Log::error('MyFatoorah payment initialization failed', [
                'error' => $e->getMessage(),
                'order_id' => $order->id,
                'trace' => $e->getTraceAsString()
            ]);
            
            return [
                'status' => 'error',
                'message' => $e->getMessage()
            ];
        }
    }

    /**
     * Format order items for MyFatoorah invoice
     *
     * @param Order $order
     * @return array
     */
    private function formatOrderItems(Order $order)
    {
        $items = [];
        $totalItemsValue = 0;

        // Log initial values
        Log::info('Starting order items calculation', [
            'order_id' => $order->id,
            'final_total' => $order->final_total,
            'vat_amount' => $order->vat_amount,
            'coupon_amount' => $order->coupon_amount,
            'delivery_fee' => $order->delivery_fee ?? 0
        ]);

        // Add products
        foreach ($order->items as $item) {
            $itemTotal = round($item->price * $item->quantity, 2);
            $totalItemsValue += $itemTotal;
            
            Log::info('Product item calculation', [
                'product' => $item->product->title,
                'price' => $item->price,
                'quantity' => $item->quantity,
                'item_total' => $itemTotal,
                'running_total' => $totalItemsValue
            ]);

            $items[] = [
                'ItemName' => $item->product->title,
                'Quantity' => $item->quantity,
                'UnitPrice' => round($item->price, 2),
            ];
        }

      
        // Add coupon discount if applicable (as a negative value)
        if ($order->coupon_amount > 0) {
            $couponAmount = round($order->coupon_amount, 2);
            $totalItemsValue -= $couponAmount;
            Log::info('Adding coupon discount', [
                'coupon_amount' => $couponAmount,
                'running_total' => $totalItemsValue
            ]);

            $items[] = [
                'ItemName' => 'Coupon Discount',
                'Quantity' => 1,
                'UnitPrice' => -$couponAmount,
            ];
        }

        // Round the total to 2 decimal places
        $totalItemsValue = round($totalItemsValue, 2);

        Log::info('Final calculation', [
            'calculated_total' => $totalItemsValue,
            'order_final_total' => $order->final_total,
            'difference' => abs($totalItemsValue - $order->final_total),
            'items' => $items
        ]);

        return $items;
    }

    /**
     * Handle MyFatoorah payment callback
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handlePaymentCallback(Request $request)
    {
        try {
            $pay = new PaymentMyfatoorahApiV2(
                config('services.myfatoorah.token'),
                config('services.myfatoorah.test_mode', true)
            );

            $responseData = $pay->getPaymentStatus($request->paymentId, 'PaymentId');
            $responseDataArr = json_decode(json_encode($responseData), true);
            if ($responseDataArr['focusTransaction']['TransactionStatus'] === 'Succss') {
                $orderId = $responseDataArr['CustomerReference'];
                $order = Order::findOrFail($orderId);
                // Store payment details
                $order->update([
                    'payment_status' => 'paid',
                    'status' => 'new',
                    'pay_status' => 1,
                    'payment_method_details' => [
                        'transaction_id' => $responseDataArr['focusTransaction']['TransactionId'],
                        'payment_method' => $responseDataArr['focusTransaction']['PaymentGateway'],
                        'payment_date' => $responseDataArr['focusTransaction']['TransactionDate'],
                    ]
                ]);

                // Clear the cart only after successful payment
                $cart = $this->cartService->getCart($order->user);
                $this->clearCart($cart);

                // Update order status

                // Add order status history
                $this->addOrderStatusHistory($order, $order->user, OrderStatus::NEW);
    
                // Notify delivery personnel

                return Responder::success(__('apis.success'));
            }else{
                $orderId = $responseDataArr['CustomerReference'];

                $order = Order::findOrFail($orderId);
                if ($order) {
                    $order->update([
                        'payment_status' => 'failed',
                        'pay_status' => 2,

                        'payment_method_details' => [
                            'error' => $request->error ?? 'Payment failed',
                            'payment_id' => $request->paymentId,
                            'error_date' => now()
                        ]
                    ]);

                    // Add order status history
                    $this->addOrderStatusHistory($order, $order->user, OrderStatus::PAYMENT_FAILED);
                }

                
                return Responder::error(__('apis.faild'));

            }


        } catch (\Exception $e) {
            Log::error('Payment callback processing failed', [
                'error' => $e->getMessage(),
                'payment_id' => $request->paymentId
            ]);

            return response()->json([
                'status' => 'error',
                'message' => __('apis.payment_processing_failed')
            ], 500);
        }
    }

    /**
     * Handle MyFatoorah payment error
     *
     * @param Request $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function handlePaymentError(Request $request)
    {
        
        try {
            Log::error('Payment error occurred', [
                'payment_id' => $request->paymentId,
                'error' => $request->error,
                'data' => $request->all()
            ]);

            // If we have an order reference, update its status
            if ($request->has('CustomerReference')) {
                $orderId = $request->CustomerReference;
                $order = Order::find($orderId);
                
                if ($order) {
                    $order->update([
                        'payment_status' => 'failed',
                        'payment_method_details' => [
                            'error' => $request->error ?? 'Payment failed',
                            'payment_id' => $request->paymentId,
                            'error_date' => now()
                        ]
                    ]);

                    // Add order status history
                    $this->addOrderStatusHistory($order, $order->user, OrderStatus::PAYMENT_FAILED);
                }
            }

            return response()->json([
                'status' => 'error',
                'message' => __('apis.payment_failed')
            ], 400);

        } catch (\Exception $e) {
            Log::error('Payment error handling failed', [
                'error' => $e->getMessage(),
                'payment_id' => $request->paymentId
            ]);

            return response()->json([
                'status' => 'error',
                'message' => __('apis.payment_processing_failed')
            ], 500);
        }
    }
}
