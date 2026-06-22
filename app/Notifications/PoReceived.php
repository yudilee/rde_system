<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\PurchaseOrderHeader;
use App\Models\GoodsReceipt;

class PoReceived extends Notification
{
    use Queueable;

    protected $po;
    protected $gr;

    public function __construct(PurchaseOrderHeader $po, GoodsReceipt $gr)
    {
        $this->po = $po;
        $this->gr = $gr;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        return [
            'title' => 'Purchase Order Received',
            'message' => "PO #{$this->po->voucher_number} has been received via GR #{$this->gr->gr_number}.",
            'url' => route('purchase-orders.show', $this->po->id),
            'type' => 'po_received',
            'po_id' => $this->po->id,
            'gr_id' => $this->gr->id,
        ];
    }
}
