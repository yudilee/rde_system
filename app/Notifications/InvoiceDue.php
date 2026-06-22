<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\AccountsReceivable;

class InvoiceDue extends Notification
{
    use Queueable;

    protected $invoice;

    public function __construct(AccountsReceivable $invoice)
    {
        $this->invoice = $invoice;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $dueDate = $this->invoice->voucher_date ? $this->invoice->voucher_date->addDays(30)->format('Y-m-d') : 'TBD';
        $amount = number_format($this->invoice->total_amount, 2);
        return [
            'title' => 'Invoice Payment Due Warning',
            'message' => "Invoice #{$this->invoice->voucher_number} of amount {$amount} is due on {$dueDate}.",
            'url' => route('accounts-receivable.show', $this->invoice->id),
            'type' => 'invoice_due',
            'invoice_id' => $this->invoice->id,
            'voucher_number' => $this->invoice->voucher_number,
        ];
    }
}
