<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SchoolYear extends Model
{
    protected $fillable = ['name', 'is_active', 'is_archived'];

    protected $casts = [
        'is_active'   => 'boolean',
        'is_archived' => 'boolean',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    public function guardians(): HasMany
    {
        return $this->hasMany(Guardian::class);
    }

    public function ptaFees(): HasMany
    {
        return $this->hasMany(PtaFee::class);
    }

    // ── Scopes ─────────────────────────────────────────────────────────────────

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeArchived($query)
    {
        return $query->where('is_archived', true);
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public static function getActive(): ?self
    {
        return static::where('is_active', true)->first();
    }

    /** Extract the starting year from a "YYYY-YYYY" string (e.g. 2024). */
    public function getStartYearAttribute(): string
    {
        return substr($this->name, 0, 4);
    }
}
