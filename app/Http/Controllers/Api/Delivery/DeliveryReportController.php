<?php

namespace App\Http\Controllers\Api\Delivery;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\Order\ReportOrderRequest;
use App\Services\DeliveryOrderReportService;
use App\Services\Responder;
use Illuminate\Http\JsonResponse;

class DeliveryReportController extends Controller
{
    protected $deliveryReportService;

    public function __construct(DeliveryOrderReportService $deliveryReportService)
    {
        $this->deliveryReportService = $deliveryReportService;
    }

    /**
     * Report delivery issue
     */
    public function store(ReportOrderRequest $request): JsonResponse
    {
        try {
            $user = auth()->user();

            $this->deliveryReportService->reportDelivery($user, $request->validated());
            

            return Responder::success(null, ['message' => __('apis.delivery_reported_successfully')]);
        } catch (\Exception $e) {
            return Responder::error($e->getMessage(), [], 422);
        }
    }
}
