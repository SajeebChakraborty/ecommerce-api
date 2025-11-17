<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class LowStockNotification extends Notification
{
    use Queueable;

    public function __construct(protected $inventory) {}

    public function via($notifiable) { return ['mail','database']; }

    public function toMail($notifiable)
    {
        return (new \Illuminate\Notifications\Messages\MailMessage)
            ->subject('Low stock alert for ' . $this->inventory->variant->product->name)
            ->line('Stock is low for variant ' . $this->inventory->variant->sku)
            ->line('Available: ' . ($this->inventory->quantity - $this->inventory->reserved));
    }

    public function toArray($notifiable)
    {
        return [
            'product' => $this->inventory->variant->product->name,
            'sku' => $this->inventory->variant->sku,
            'available' => $this->inventory->quantity - $this->inventory->reserved
        ];
    }
}
