<?php

namespace App\Notifications;

use App\Models\Product;
use Illuminate\Notifications\Notification;

class ProductOutOfStock extends Notification
{
    public function __construct(public Product $product) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        return [
            'title' => 'نفد المخزون',
            'message' => "نفدت كمية المنتج «{$this->product->name}»",
            'url' => route('admin.products.edit', $this->product),
        ];
    }
}
