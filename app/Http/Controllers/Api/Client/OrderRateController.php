<?php

namespace App\Http\Controllers\Api\Client;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Order\RateOrderRequest;
use App\Http\Resources\Api\Order\OrderRateResource;
use App\Services\OrderRateService;
use App\Services\Responder;
use App\Traits\ResponseTrait;

class OrderRateController extends Controller
{
    use ResponseTrait;

    /**
     * @var OrderRateService
     */
    protected $orderRateService;

    /**
     * OrderRateController constructor.
     *
     * @param OrderRateService $orderRateService
     */
    public function __construct(OrderRateService $orderRateService)
    {
        $this->orderRateService = $orderRateService;
    }

    /**
     * Rate an order
     *
     * @param RateOrderRequest $request
     * @return \Illuminate\Http\JsonResponse
     */
  public function store(RateOrderRequest $request)
{
    try {
        $user = auth()->user();
        $rating = $this->orderRateService->rateOrder($user, $request->validated());

        $order = $rating->order;
        $deliveryUser = $order->delivery ?? null;

        if ($deliveryUser) {
            \Log::info('🔔 إرسال إشعار تقييم الطلب للدليفري: ' . $deliveryUser->id);
            $deliveryUser->notify(new \App\Notifications\OrderRatedNotification($order));
        } else {
            \Log::warning('🚫 لا يوجد دليفري مرتبط بالطلب رقم: ' . $order->id);
        }

        return Responder::success(
            null,
            ['message' => __('apis.order_rated_successfully')]
        );
    } catch (\Exception $e) {
        \Log::error('❌ خطأ أثناء تقييم الطلب: ' . $e->getMessage());
        return Responder::error($e->getMessage(), [], 422);
    }
}



   
}
