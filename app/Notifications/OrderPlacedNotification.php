<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Order;

class OrderPlacedNotification extends Notification
{
    use Queueable;

    public function __construct(protected Order $order) {}

    public function via($notifiable)
    {
        return ['mail','database'];
    }

    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Order placed: ' . $this->order->uuid)
            ->greeting('Hello ' . $notifiable->name)
            ->line('Your order has been placed. Order #: ' . $this->order->uuid)
            ->action('View order', url('/orders/'.$this->order->uuid))
            ->line('Thank you for ordering!');
    }

    public function toArray($notifiable)
    {
        return ['order_id' => $this->order->id, 'uuid' => $this->order->uuid];
    }
}
