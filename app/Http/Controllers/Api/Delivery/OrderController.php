<?php
namespace App\Http\Controllers\Api\Delivery;

use App\Models\Order;
use App\Services\Responder;
use Illuminate\Http\Request;
use App\Traits\ResponseTrait;
use App\Services\OrderService;
use App\Http\Controllers\Controller;
use App\Notifications\OrderStatusUpdated;
use App\Http\Resources\Api\Order\OrderResource;
use App\Notifications\OrderStatusUpdateNotification;
use App\Http\Requests\Api\Order\UpdateOrderStatusRequest;

class OrderController extends Controller
{
    use ResponseTrait;

    /**
     * @var OrderService
     */
    protected $orderService;

    /**
     * OrderController constructor.
     *
     * @param OrderService $orderService
     */
    public function __construct(OrderService $orderService)
    {
        $this->orderService = $orderService;
    }

    public function orderStats()
    {
        $data = $this->orderService->orderStats();

        return Responder::success($data);
    }
    public function filter(Request $request)
    {
     $orders = $this->orderService->getOrdersByFilters(
        $request->status,
        $request->search
    );

        return Responder::success(OrderResource::collection($orders), [
            // 'message' => __('apis.success'),
        ]);
    }


//     public function filter(Request $request)
// {
//     $orders = $this->orderService->getOrdersByFilters(
//         $request->status,
//         $request->search
//     );

//     return Responder::success(OrderResource::collection($orders), [
//         // 'message' => __('apis.success'),
//     ]);
// }

    public function show($id)
    {
        $order = Order::with([  'items.product',
        'user',
        'address.city',
        'city',
        'paymentMethod',
        'deliveryPeriod',
        'rating'])
            ->select(['id', 'status', 'created_at', 'user_id', 'notes', 'address_id', 'lat', 'lng'])
            ->find($id);
        if (!$order) {
            return Responder::error(__('apis.order_not_found'), [], 404);
        }

        return Responder::success(new OrderResource($order));
    }

    /**
     * Update order status (except cancel)
     *
     * @param int $id
     * @param \App\Http\Requests\Api\Order\UpdateOrderStatusRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
    public function updateOrderStatus($id, UpdateOrderStatusRequest $request)
    {
        try {
            $user      = auth()->user();
            $validated = $request->validated();

            $order = Order::find($id);
            if (!$order) {
                return Responder::error(__('apis.order_not_found'), [], 404);
            }

            $result = $this->orderService->updateOrderStatus(
                $user,
                $id,
                $validated['status']
            );

        // $order->user->notify(new OrderStatusUpdateNotification($order));


            return Responder::success( __('apis.order_status_updated'));
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 422);
        }
    }
}
