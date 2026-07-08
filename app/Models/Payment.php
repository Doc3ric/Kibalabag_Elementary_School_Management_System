<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Payment extends Model
{
    protected $fillable = [
        'parent_id',
        'pta_fee_id',
        'amount_paid',
        'learner_fee',
        'balance',
        'payment_status',
        'date_paid',
        'or_number',
        'received_by',
        'remarks',
        'voided_at',
        'voided_by',
    ];

    protected $casts = [
        'date_paid'    => 'date',
        'amount_paid'  => 'decimal:2',
        'learner_fee'  => 'decimal:2',
        'balance'      => 'decimal:2',
        'voided_at'    => 'datetime',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function guardian(): BelongsTo
    {
        // withTrashed so we can still see payment history for soft-deleted parents
        return $this->belongsTo(Guardian::class, 'parent_id')->withTrashed();
    }

    public function ptaFee(): BelongsTo
    {
        return $this->belongsTo(PtaFee::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    /** Total amount collected in this payment (SPTA + learner fee). */
    public function getTotalAmountAttribute(): float
    {
        return (float) $this->amount_paid + (float) $this->learner_fee;
    }

    public function getStatusBadgeClassAttribute(): string
    {
        if ($this->isVoided()) return 'secondary';
        return match($this->payment_status) {
            'Paid'    => 'success',
            'Partial' => 'warning',
            default   => 'danger',
        };
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    /** Check whether this payment has been voided. */
    public function isVoided(): bool
    {
        return ! is_null($this->voided_at);
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    /** Exclude voided payments (for financial totals). */
    public function scopeActive(Builder $query): Builder
    {
        return $query->whereNull('voided_at');
    }
}
