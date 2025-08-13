<?php

namespace App\Services;

use App\Models\Order;
use App\Models\OrderReport;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class DeliveryOrderReportService
{
    /**
     * Report an order issue by the delivery
     */
    public function reportDelivery(User $user, array $data): OrderReport
    {
        DB::beginTransaction();

        try {
            $order = Order::findOrFail($data['order_id']);

            // $this->validateOrderAssignedToDelivery($order, $user);
            $this->validateOrderNotAlreadyReported($order, $user);

            $report = OrderReport::create([
                'user_id' => $user->id,
                'order_id' => $order->id,
                'note' => $data['note'] ?? null,
            ]);

            $order->update(['status' => 'reported']);

        

            DB::commit();

            return $report->load(['order', 'user']);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Delivery report failed', [
                'error' => $e->getMessage(),
                'order_id' => $data['order_id'] ?? null,
                'user_id' => $user->id,
            ]);
            throw $e;
        }
    }

    /**
     * Ensure the order is assigned to this delivery
     */
    private function validateOrderAssignedToDelivery(Order $order, User $user): void
    {
        if ($order->delivery_id !== $user->id) {
            throw new \Exception(__('apis.order_not_assigned_to_delivery'));
        }
    }

    /**
     * Ensure this delivery has not already reported this order
     */
    private function validateOrderNotAlreadyReported(Order $order, User $user): void
    {
        $existingReport = OrderReport::where('order_id', $order->id)
            ->where('user_id', $user->id)
            ->first();

        if ($existingReport) {
            throw new \Exception(__('apis.order_already_reported'));
        }
    }
}
