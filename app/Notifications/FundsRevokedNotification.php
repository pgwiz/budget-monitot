<?php

namespace App\Notifications;

use App\Models\AllocationRevocation;
use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class FundsRevokedNotification extends Notification
{
    use Queueable;

    public function __construct(
        private AllocationRevocation $revocation
    ) {}

    public function via(object $notifiable): array
    {
        return ['database'];
    }

    public function toArray(object $notifiable): array
    {
        $allocation = $this->revocation->allocation;
        $fromUser = $this->revocation->revokedBy;
        $amount = number_format((float) $allocation->amount, 2);

        return [
            'type' => 'revocation',
            'allocation_id' => $allocation->id,
            'message' => "{$fromUser->name} has revoked the KES {$amount} allocation. Reason: {$this->revocation->reason}",
            'amount' => $allocation->amount,
            'from_user' => $fromUser->name,
            'reason' => $this->revocation->reason,
        ];
    }
}
