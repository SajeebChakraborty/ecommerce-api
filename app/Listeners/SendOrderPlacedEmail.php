<?php

namespace App\Listeners;

use App\Events\OrderPlaced;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Notification;
use App\Notifications\OrderPlacedNotification;

class SendOrderPlacedEmail implements ShouldQueue
{
    public function handle(OrderPlaced $event)
    {
        $order = $event->order;
        $order->user->notify(new OrderPlacedNotification($order));
    }
}
