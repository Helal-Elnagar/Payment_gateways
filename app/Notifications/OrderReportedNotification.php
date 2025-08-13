<?php
namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class OrderReportedNotification extends Notification
{
    use Queueable;

    public $order;

    public function __construct($order)
    {
        $this->order = $order;
    }

    public function via($notifiable)
    {
        return ['database'];
    }

    public function toArray($notifiable)
    {
        return [
            'type'      => 'order_reported',
            'order_id'  => $this->order->id,
            'order_num' => $this->order->order_num ?? '',
            'message'   => 'قام العميل بالإبلاغ عن الطلب رقم ' . ($this->order->order_num ?? ''),
        ];
    }
}
