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
        'father_last_name',
        'father_first_name',
        'father_middle_name',
        'mother_last_name',
        'mother_first_name',
        'mother_middle_name',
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

    /** "ALENTON, Joseph A. & MARIA B." */
    public function getFullNameAttribute(): string
    {
        $names = [];
        
        if ($this->father_last_name && $this->father_first_name) {
            $f = strtoupper($this->father_last_name) . ', ' . $this->father_first_name;
            if ($this->father_middle_name) {
                $f .= ' ' . substr($this->father_middle_name, 0, 1) . '.';
            }
            $names[] = $f;
        }

        if ($this->mother_last_name && $this->mother_first_name) {
            $m = strtoupper($this->mother_last_name) . ', ' . $this->mother_first_name;
            if ($this->mother_middle_name) {
                $m .= ' ' . substr($this->mother_middle_name, 0, 1) . '.';
            }
            $names[] = $m;
        }

        return count($names) > 0 ? implode(' & ', $names) : 'Unknown Guardian';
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

    protected static function booted()
    {
        static::deleting(function (Guardian $guardian) {
            foreach ($guardian->children()->get() as $child) {
                $child->delete();
            }
        });

        static::restoring(function (Guardian $guardian) {
            foreach ($guardian->children()->onlyTrashed()->get() as $child) {
                $child->restore();
            }
        });
    }
}
