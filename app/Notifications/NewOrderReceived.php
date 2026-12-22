<?php

namespace App\Notifications;

use App\Models\Order;
use Illuminate\Notifications\Notification;

class NewOrderReceived extends Notification
{
    public function __construct(public Order $order) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'طلب جديد',
            'message' => "وصل طلب جديد {$this->order->number} من {$this->order->shipping_name}",
            'url' => route('admin.orders.show', $this->order),
        ];
    }
}
