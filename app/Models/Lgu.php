<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Lgu extends Model
{
    use HasFactory;

    protected $fillable = [
        'region_id',
        'province_id',
        'name',
        'code',
        'type',
        'submission_url',
        'submission_instructions',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function region(): BelongsTo
    {
        return $this->belongsTo(Region::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function submissions(): HasMany
    {
        return $this->hasMany(LguSubmission::class);
    }

    public function projectSubmissions(): HasMany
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

    public function scopeByType($query, string $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByRegion($query, int $regionId)
    {
        return $query->where('region_id', $regionId);
    }

    public function scopeByProvince($query, int $provinceId)
    {
        return $query->where('province_id', $provinceId);
    }

    public function getSubmissionUrlAttribute($value)
    {
        return $value;
    }

    public function hasSubmissionLink(): bool
    {
        return !empty($this->submission_url);
    }

    public function getSubmissionStatusForProject(int $projectId, int $requirementId, int $referenceYearId): ?string
    {
        $submission = $this->projectSubmissions()
            ->where('project_id', $projectId)
            ->where('project_requirement_id', $requirementId)
            ->where('reference_year_id', $referenceYearId)
            ->first();

        return $submission?->status;
    }
}