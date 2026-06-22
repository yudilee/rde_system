<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\Part;

class LowStockAlert extends Notification
{
    use Queueable;

    protected $part;

    public function __construct(Part $part)
    {
        $this->part = $part;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Low Stock Warning',
            'message' => "Part {$this->part->part_number} is low on stock ({$this->part->stock_qty} <= {$this->part->min_stock}).",
            'url' => route('parts.show', $this->part->id),
            'type' => 'low_stock_alert',
            'part_id' => $this->part->id,
            'part_number' => $this->part->part_number,
        ];
    }
}
