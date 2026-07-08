<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Guardian extends Model
{
    use SoftDeletes;

    // The actual DB table name (cannot use 'Parent' as class name — reserved PHP keyword)
    protected $table = 'parents';

    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'contact_number',
        'address',
        'school_year_id',
        'is_4ps',
        'paid_homeroom',
        'brigada_completed',
        'brigada_months',
    ];

    protected $casts = [
        'is_4ps' => 'boolean',
        'paid_homeroom' => 'boolean',
        'brigada_completed' => 'boolean',
        'brigada_months' => 'array',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function children(): HasMany
    {
        return $this->hasMany(Student::class, 'parent_id');
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class, 'parent_id');
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    /** "DE LA CRUZ, Juan A." */
    public function getFullNameAttribute(): string
    {
        $name = strtoupper($this->last_name) . ', ' . $this->first_name;
        if ($this->middle_name) {
            $name .= ' ' . substr($this->middle_name, 0, 1) . '.';
        }
        return $name;
    }

    // ── Payment helpers ────────────────────────────────────────────────────────

    /** Total SPTA membership amount paid (excludes learner fee) for a specific PTA fee. */
    public function totalSptaPaid(int $feeId): float
    {
        return (float) $this->payments()
            ->where('pta_fee_id', $feeId)
            ->whereNull('voided_at')
            ->sum('amount_paid');
    }

    /** Total learner (voluntary) fee paid for a specific PTA fee. */
    public function totalLearnerPaid(int $feeId): float
    {
        return (float) $this->payments()
            ->where('pta_fee_id', $feeId)
            ->whereNull('voided_at')
            ->sum('learner_fee');
    }

    /** Remaining SPTA membership balance for a specific PTA fee. */
    public function sptaBalanceFor(int $feeId): float
    {
        $fee = PtaFee::find($feeId);
        if (! $fee) return 0;
        return max(0, $fee->amount - $this->totalSptaPaid($feeId));
    }

    /** Payment status for the SPTA membership fee. */
    public function paymentStatusFor(int $feeId): string
    {
        $paid = $this->totalSptaPaid($feeId);
        if ($paid <= 0) return 'Unpaid';

        $fee = PtaFee::find($feeId);
        if (! $fee) return 'Unpaid';

        return $paid >= $fee->amount ? 'Paid' : 'Partial';
    }

    /** Suggested learner fee amount based on enrolled children count (₱100 each). */
    public function suggestedLearnerFee(): float
    {
        return $this->children()->count() * 100.0;
    }
}
