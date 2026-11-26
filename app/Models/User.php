<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

#[Fillable(['name', 'email', 'password', 'role', 'lgu_id'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public const ROLE_SUPER_ADMIN = 'super_admin';
    public const ROLE_PROJECT_ADMIN = 'project_admin';
    public const ROLE_LGU_USER = 'lgu_user';

    public const ROLES = [
        self::ROLE_SUPER_ADMIN => 'Super Administrator',
        self::ROLE_PROJECT_ADMIN => 'Project Administrator',
        self::ROLE_LGU_USER => 'LGU User',
    ];

    public function lgu(): BelongsTo
    {
        return $this->belongsTo(Lgu::class);
    }

    public function reviewedSubmissions(): HasMany
    {
        return $this->hasMany(LguSubmission::class, 'reviewed_by');
    }

    public function projectSubmissionsReviewed(): HasMany
    {
        return $this->hasMany(Submission::class, 'reviewed_by');
    }

    public function submissionHistories(): HasMany
    {
        return $this->hasMany(SubmissionHistory::class, 'changed_by');
    }

    public function projectSubmissionHistories(): HasMany
    {
        return $this->hasMany(\App\Models\SubmissionHistory::class, 'changed_by');
    }

    public function announcements(): HasMany
    {
        return $this->hasMany(Announcement::class, 'created_by');
    }

    public function isSuperAdmin(): bool
    {
        return $this->role === self::ROLE_SUPER_ADMIN;
    }

    public function isProjectAdmin(): bool
    {
        return $this->role === self::ROLE_PROJECT_ADMIN;
    }

    public function isLguUser(): bool
    {
        return $this->role === self::ROLE_LGU_USER;
    }

    public function isAdmin(): bool
    {
        return in_array($this->role, [self::ROLE_SUPER_ADMIN, self::ROLE_PROJECT_ADMIN]);
    }

    public function canAccessLgu(int $lguId): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }
        if ($this->isLguUser()) {
            return $this->lgu_id === $lguId;
        }
        return true; // Project admins can access all LGUs
    }
}