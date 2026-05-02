<?php

namespace App\Notifications;

use App\Models\Allocation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FundsAllocatedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private Allocation $allocation
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $fromUser = $this->allocation->allocatedBy;
        $amount = number_format((float) $this->allocation->amount, 2);

        return [
            'type' => 'allocation',
            'allocation_id' => $this->allocation->id,
            'message' => "{$fromUser->name} has allocated KES {$amount} to your sector" .
                ($this->allocation->comment ? ": {$this->allocation->comment}" : ''),
            'amount' => $this->allocation->amount,
            'from_user' => $fromUser->name,
        ];
    }
}
