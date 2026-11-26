<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LguSubmission extends Model
{
    use HasFactory;

    protected $fillable = [
        'lgu_id',
        'submission_program_id',
        'status',
        'submitted_date',
        'remarks',
        'submitted_documents',
        'reviewed_by',
        'reviewed_at',
    ];

    protected $casts = [
        'submitted_date' => 'date',
        'reviewed_at' => 'datetime',
        'submitted_documents' => 'array',
    ];

    public const STATUS_NOT_SUBMITTED = 'Not Yet Submitted';
    public const STATUS_SUBMITTED = 'Submitted';
    public const STATUS_FOR_REVISION = 'For Revision';
    public const STATUS_ACCEPTED = 'Accepted';
    public const STATUS_OVERDUE = 'Overdue';

    public const STATUSES = [
        self::STATUS_NOT_SUBMITTED,
        self::STATUS_SUBMITTED,
        self::STATUS_FOR_REVISION,
        self::STATUS_ACCEPTED,
        self::STATUS_OVERDUE,
    ];

    public function lgu(): BelongsTo
    {
        return $this->belongsTo(Lgu::class);
    }

    public function program(): BelongsTo
    {
        return $this->belongsTo(SubmissionProgram::class);
    }

    public function reviewer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reviewed_by');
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

    public function scopeByProgram($query, int $programId)
    {
        return $query->where('submission_program_id', $programId);
    }

    public function getStatusColorAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_NOT_SUBMITTED => 'gray',
            self::STATUS_SUBMITTED => 'blue',
            self::STATUS_FOR_REVISION => 'orange',
            self::STATUS_ACCEPTED => 'green',
            self::STATUS_OVERDUE => 'red',
            default => 'gray',
        };
    }

    public function getStatusIconAttribute(): string
    {
        return match ($this->status) {
            self::STATUS_NOT_SUBMITTED => 'heroicon-o-clock',
            self::STATUS_SUBMITTED => 'heroicon-o-paper-airplane',
            self::STATUS_FOR_REVISION => 'heroicon-o-arrow-path',
            self::STATUS_ACCEPTED => 'heroicon-o-check-circle',
            self::STATUS_OVERDUE => 'heroicon-o-exclamation-triangle',
            default => 'heroicon-o-question-mark-circle',
        };
    }

    public function isOverdue(): bool
    {
        if ($this->status === self::STATUS_ACCEPTED) {
            return false;
        }
        return $this->program->deadline < now()->toDateString() && $this->status === self::STATUS_NOT_SUBMITTED;
    }

    public function canBeUpdatedByAdmin(): bool
    {
        return in_array($this->status, [
            self::STATUS_NOT_SUBMITTED,
            self::STATUS_SUBMITTED,
            self::STATUS_FOR_REVISION,
            self::STATUS_OVERDUE,
        ]);
    }
}