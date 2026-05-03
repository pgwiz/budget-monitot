<?php

namespace App\Services;

use App\Models\Allocation;
use App\Models\AllocationRevocation;
use App\Notifications\FundsAllocatedNotification;
use App\Notifications\FundsRevokedNotification;

class NotificationService
{
    public function notifyAllocation(Allocation $allocation): void
    {
        $toSector = $allocation->toSector;
        $officer = $toSector->responsibleUser;

        if ($officer) {
            $officer->notify(new FundsAllocatedNotification($allocation));
        }
    }

    public function notifyRevocation(AllocationRevocation $revocation): void
    {
        $allocation = $revocation->allocation;
        $toSector = $allocation->toSector;
        $officer = $toSector->responsibleUser;

        if ($officer) {
            $officer->notify(new FundsRevokedNotification($revocation));
        }
    }
}
