<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;
use App\Models\JobOrder;

class JobOverdue extends Notification
{
    use Queueable;

    protected $job;

    public function __construct(JobOrder $job)
    {
        $this->job = $job;
    }

    public function via($notifiable): array
    {
        return ['database'];
    }

    public function toArray($notifiable): array
    {
        $dueDate = $this->job->delivery_date ? $this->job->delivery_date->format('Y-m-d') : 'TBD';
        return [
            'title' => 'Job Order Overdue Alert',
            'message' => "Job Order #{$this->job->job_number} is overdue (Due Date: {$dueDate}).",
            'url' => route('job-orders.show', $this->job->id),
            'type' => 'job_overdue',
            'job_id' => $this->job->id,
            'job_number' => $this->job->job_number,
        ];
    }
}
