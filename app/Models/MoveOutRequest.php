<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MoveOutRequest extends Model
{
    protected $fillable = [
        'tenant_id', 'unit_id', 'agreement_id',
        'requested_move_out_date', 'actual_move_out_date',
        'reason', 'status',
        'inspected_by', 'inspected_at', 'inspection_result', 'inspection_notes',
        'prorated_rent', 'late_charges', 'damage_charges', 'other_charges',
        'deposit_refund', 'total_deductions', 'net_refund',
        'approved_by', 'approved_at', 'manager_notes',
    ];

    protected $casts = [
        'requested_move_out_date' => 'date',
        'actual_move_out_date'    => 'date',
        'inspected_at'            => 'datetime',
        'approved_at'             => 'datetime',
        'prorated_rent'           => 'decimal:2',
        'late_charges'            => 'decimal:2',
        'damage_charges'          => 'decimal:2',
        'other_charges'           => 'decimal:2',
        'deposit_refund'          => 'decimal:2',
        'total_deductions'        => 'decimal:2',
        'net_refund'              => 'decimal:2',
    ];

    // ── Status helpers ──────────────────────────────────────────────────────

    const STATUS_PENDING              = 'pending';
    const STATUS_INSPECTION_SCHEDULED = 'inspection_scheduled';
    const STATUS_INSPECTION_DONE      = 'inspection_done';
    const STATUS_SETTLEMENT_GENERATED = 'settlement_generated';
    const STATUS_APPROVED             = 'approved';
    const STATUS_COMPLETED            = 'completed';

    public function statusLabel(): string
    {
        return match($this->status) {
            'pending'               => 'Pending',
            'inspection_scheduled'  => 'Inspection Scheduled',
            'inspection_done'       => 'Inspection Done',
            'settlement_generated'  => 'Settlement Generated',
            'approved'              => 'Approved',
            'completed'             => 'Completed',
            default                 => ucfirst($this->status),
        };
    }

    public function statusColor(): string
    {
        return match($this->status) {
            'pending'               => 'yellow',
            'inspection_scheduled'  => 'blue',
            'inspection_done'       => 'purple',
            'settlement_generated'  => 'orange',
            'approved'              => 'green',
            'completed'             => 'gray',
            default                 => 'gray',
        };
    }

    public function stepNumber(): int
    {
        return match($this->status) {
            'pending'               => 1,
            'inspection_scheduled'  => 2,
            'inspection_done'       => 3,
            'settlement_generated'  => 4,
            'approved'              => 5,
            'completed'             => 6,
            default                 => 1,
        };
    }

    // ── Relationships ───────────────────────────────────────────────────────

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class);
    }

    public function agreement(): BelongsTo
    {
        return $this->belongsTo(TenancyAgreement::class, 'agreement_id');
    }

    public function inspector(): BelongsTo
    {
        return $this->belongsTo(User::class, 'inspected_by');
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function damageItems(): HasMany
    {
        return $this->hasMany(DamageItem::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(MoveOutActivity::class)->latest();
    }
}
