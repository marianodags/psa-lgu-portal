<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SubmissionProgram extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'submission_instructions',
        'opening_date',
        'deadline',
        'required_documents',
        'status',
        'year',
        'is_active',
    ];

    protected $casts = [
        'opening_date' => 'date',
        'deadline' => 'date',
        'required_documents' => 'array',
        'is_active' => 'boolean',
    ];

    public function submissions(): HasMany
    {
        return $this->hasMany(LguSubmission::class);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->where('status', 'Active');
    }

    public function scopeCurrent($query)
    {
        $today = now()->toDateString();
        return $query->where('is_active', true)
            ->where('status', 'Active')
            ->where('opening_date', '<=', $today)
            ->where('deadline', '>=', $today);
    }

    public function scopeByYear($query, string $year)
    {
        return $query->where('year', $year);
    }

    public function isOverdue(): bool
    {
        return $this->deadline < now()->toDateString() && $this->status === 'Active';
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            'Draft' => 'gray',
            'Active' => 'green',
            'Closed' => 'red',
            default => 'gray',
        };
    }
}