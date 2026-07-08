<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Student extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'last_name',
        'first_name',
        'middle_name',
        'age',
        'address',
        'grade_level',
        'section_id',
        'school_year_id',
        'parent_id',
    ];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function section(): BelongsTo
    {
        return $this->belongsTo(Section::class);
    }

    public function schoolYear(): BelongsTo
    {
        return $this->belongsTo(SchoolYear::class);
    }

    public function parent(): BelongsTo
    {
        return $this->belongsTo(Guardian::class, 'parent_id');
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

    public function getGradeLabelAttribute(): string
    {
        return $this->grade_level === 'kinder'
            ? 'Kinder'
            : 'Grade ' . $this->grade_level;
    }

    // ── Grade map for promotion ────────────────────────────────────────────────

    public static function nextGrade(string $current): ?string
    {
        $map = [
            'kinder' => '1',
            '1'      => '2',
            '2'      => '3',
            '3'      => '4',
            '4'      => '5',
            '5'      => '6',
            '6'      => null, // graduates
        ];
        return $map[$current] ?? null;
    }
}
