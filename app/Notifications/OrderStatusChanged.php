<?php

namespace App\Notifications;

use App\Enums\OrderStatus;
use App\Models\Order;
use Illuminate\Notifications\Notification;

class OrderStatusChanged extends Notification
{
    public function __construct(
        public Order $order,
        public OrderStatus $status,
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'تحديث على طلبك',
            'message' => "طلبك {$this->order->number} أصبح: {$this->status->label()}",
            'url' => route('orders.show', $this->order),
        ];
    }
}
