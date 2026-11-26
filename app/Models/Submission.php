<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Submission extends Model
{
    use HasFactory;

    protected $fillable = [
        'lgu_id',
        'project_id',
        'project_requirement_id',
        'reference_year_id',
        'status',
        'submitted_date',
        'remarks',
        'revision_notes',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'submitted_date' => 'date',
        'reviewed_at' => 'datetime',
    ];

    public const STATUS_NOT_SUBMITTED = 'Not Submitted';
    public const STATUS_DRAFT = 'Draft';
    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_UNDER_REVIEW = 'Under Review';
    public const STATUS_RETURNED = 'Returned for Revision';
    public const STATUS_APPROVED = 'Approved';

    public const STATUSES = [
        self::STATUS_NOT_SUBMITTED,
        self::STATUS_DRAFT,
        self::STATUS_SUBMITTED,
        self::STATUS_UNDER_REVIEW,
        self::STATUS_RETURNED,
        self::STATUS_APPROVED,
    ];

    public function lgu(): BelongsTo
    {
        return $this->belongsTo(Lgu::class);
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function requirement(): BelongsTo
    {
        return $this->belongsTo(ProjectRequirement::class, 'project_requirement_id');
    }

    public function referenceYear(): BelongsTo
    {
        return $this->belongsTo(ReferenceYear::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }

    public function files(): HasMany
    {
        return $this->hasMany(SubmissionFile::class);
    }

    public function histories(): HasMany
    {
        return $this->hasMany(SubmissionHistory::class)->orderBy('created_at', 'desc');
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByLgu($query, int $lguId)
    {
        return $query->where('lgu_id', $lguId);
    }

    public function scopeByProject($query, int $projectId)
    {
        return $query->where('project_id', $projectId);
    }

    public function scopeByRequirement($query, int $requirementId)
    {
        return $query->where('project_requirement_id', $requirementId);
    }

    public function scopeByReferenceYear($query, int $referenceYearId)
    {
        return $query->where('reference_year_id', $referenceYearId);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_NOT_SUBMITTED => 'gray',
            self::STATUS_DRAFT => 'gray',
            self::STATUS_SUBMITTED => 'info',
            self::STATUS_UNDER_REVIEW => 'warning',
            self::STATUS_RETURNED => 'warning',
            self::STATUS_APPROVED => 'success',
            default => 'gray',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_NOT_SUBMITTED => 'heroicon-o-clock',
            self::STATUS_DRAFT => 'heroicon-o-pencil',
            self::STATUS_SUBMITTED => 'heroicon-o-paper-airplane',
            self::STATUS_UNDER_REVIEW => 'heroicon-o-eye',
            self::STATUS_RETURNED => 'heroicon-o-arrow-path',
            self::STATUS_APPROVED => 'heroicon-o-check-circle',
            default => 'heroicon-o-question-mark-circle',
        };
    }

    public function canBeSubmitted(): bool
    {
        return in_array($this->status, [
            self::STATUS_NOT_SUBMITTED,
            self::STATUS_DRAFT,
            self::STATUS_RETURNED,
        ]);
    }

    public function canBeReviewed(): bool
    {
        return in_array($this->status, [
            self::STATUS_SUBMITTED,
            self::STATUS_UNDER_REVIEW,
            self::STATUS_RETURNED,
        ]);
    }

    public function isFinal(): bool
    {
        return $this->status === self::STATUS_APPROVED;
    }
}