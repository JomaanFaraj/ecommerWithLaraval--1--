<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use App\Models\User;
use App\Notifications\NewOrderReceived;
use Illuminate\Support\Facades\Notification;

class NotifyAdminsOfNewOrder
{
    public function handle(OrderPlaced $event): void
    {
        $admins = User::where('role', 'admin')->get();

        Notification::send($admins, new NewOrderReceived($event->order));
    }
}
