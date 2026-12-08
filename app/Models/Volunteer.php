<?php

namespace App\Models;

use Database\Factories\VolunteerFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Volunteer extends Model
{
    /** @use HasFactory<VolunteerFactory> */
    use HasFactory;

    public const STATUS_PENDING = 0;

    public const STATUS_ACTIVE = 1;

    protected $fillable = [
        'user_id',
        'name',
        'job_title',
        'company_id',
        'linkedin',
        'bio',
        'photo',
        'rank_id',
        'total_hours',
        'community_join_status',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'total_hours' => 'decimal:2',
            'status' => 'integer',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function rank(): BelongsTo
    {
        return $this->belongsTo(Rank::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }

    public function taggedActivities(): BelongsToMany
    {
        return $this->belongsToMany(Activity::class, 'activity_tags', 'tagged_volunteer_id', 'activity_id');
    }

    public function galleryPhotos(): HasMany
    {
        return $this->hasMany(VolunteerPhoto::class, 'volunteer_id');
    }

    public function document(): HasOne
    {
        return $this->hasOne(VolunteerDocument::class);
    }

    public function taggedGalleryPhotos(): BelongsToMany
    {
        return $this->belongsToMany(VolunteerPhoto::class, 'volunteer_gallery_tag', 'volunteer_id', 'volunteer_gallery_id');
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'V';
    }

    public function photoUrl(): ?string
    {
        if ($this->photo === null || $this->photo === '') {
            return null;
        }

        if (str_starts_with($this->photo, 'http://') || str_starts_with($this->photo, 'https://')) {
            return $this->photo;
        }

        return asset('storage/'.$this->photo);
    }

    public function communityJoinStatus(): string
    {
        return $this->community_join_status ?: 'pending';
    }

    public function isPendingCommunityJoin(): bool
    {
        return $this->communityJoinStatus() === 'pending';
    }

    public function isPending(): bool
    {
        return (int) $this->status === self::STATUS_PENDING;
    }

    public function isActive(): bool
    {
        return (int) $this->status === self::STATUS_ACTIVE;
    }
}
