<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\PurchaseRequisition;

class PrNeedsApproval extends Notification
{
    use Queueable;

    protected $pr;

    public function __construct($pr)
    {
        $this->pr = $pr;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $part = $this->pr->part_number;
        $qty = $this->pr->quantity;
        return [
            'title' => 'Purchase Requisition Needs Approval',
            'message' => "PR #{$this->pr->voucher_number} for Part {$part} (Qty: {$qty}) requires your approval.",
            'url' => route('purchase-requisitions.show', $this->pr->id),
            'type' => 'pr_needs_approval',
            'pr_id' => $this->pr->id,
        ];
    }
}
