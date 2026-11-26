<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ReferenceYear extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_requirement_id',
        'year',
        'label',
        'opening_date',
        'deadline',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'deadline' => 'date',
        'is_active' => 'boolean',
    ];

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(ProjectRequirement::class, 'project_requirement_id');
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(Submission::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    public function getDisplayLabelAttribute(): string
    {
        return $this->label ?? $this->year;
    }

    public function isOpen(): bool
    {
        if (!$this->opening_date || !$this->deadline) {
            return true;
        }
        $today = now()->toDateString();
        return $this->opening_date <= $today && $this->deadline >= $today;
    }

    public function isOverdue(): bool
    {
        if (!$this->deadline) {
            return false;
        }
        return $this->deadline < now()->toDateString();
    }
}