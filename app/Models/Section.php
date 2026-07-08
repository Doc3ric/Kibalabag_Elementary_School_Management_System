<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Section extends Model
{
    protected $fillable = ['name', 'grade_level', 'adviser_name'];

    // ── Relationships ──────────────────────────────────────────────────────────

    public function students(): HasMany
    {
        return $this->hasMany(Student::class);
    }

    // ── Accessors ──────────────────────────────────────────────────────────────

    public function getDisplayNameAttribute(): string
    {
        $grade = $this->grade_level === 'kinder'
            ? 'Kinder'
            : 'Grade ' . $this->grade_level;

        return "{$grade} — Section {$this->name}";
    }

    // ── Helpers ────────────────────────────────────────────────────────────────

    public static function gradeLabelFor(string $level): string
    {
        return $level === 'kinder' ? 'Kinder' : 'Grade ' . $level;
    }

    public static function gradeOrder(): array
    {
        return ['kinder', '1', '2', '3', '4', '5', '6'];
    }
}
