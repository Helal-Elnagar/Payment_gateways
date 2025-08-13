<?php

use App\Http\Controllers\Api\Delivery\DeliveryReportController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\Delivery\OrderController;

Route::prefix('delivery')->middleware(['auth:sanctum','api-cors', 'api-lang'])->group(function () {
    Route::get('orders', [OrderController::class, 'filter'])->name('delivery.order.list');
    Route::get('orders/{id}', [OrderController::class, 'show']);
    Route::put('orders/{id}/status', [OrderController::class, 'updateOrderStatus']);
    Route::get('orders-stats', [OrderController::class, 'orderStats']);

    Route::post('orders/report', [DeliveryReportController::class, 'store'] );
});
