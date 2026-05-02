<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Allocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'budget_cycle_id',
        'from_sector_id',
        'to_sector_id',
        'allocated_by',
        'amount',
        'comment',
        'status',
        'allocated_at',
    ];

    protected $casts = [
        'amount' => 'string',
        'status' => 'string',
        'allocated_at' => 'datetime',
    ];

    public function budgetCycle(): BelongsTo
    {
        return $this->belongsTo(BudgetCycle::class);
    }

    public function fromSector(): BelongsTo
    {
        return $this->belongsTo(Sector::class, 'from_sector_id');
    }

    public function toSector(): BelongsTo
    {
        return $this->belongsTo(Sector::class, 'to_sector_id');
    }

    public function allocatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'allocated_by');
    }

    public function revocation(): HasOne
    {
        return $this->hasOne(AllocationRevocation::class);
    }

    public function auditLogs()
    {
        return $this->morphMany(AuditLog::class, 'subject');
    }
}
