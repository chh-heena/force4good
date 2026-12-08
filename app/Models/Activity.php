<?php

namespace App\Models;

use Database\Factories\ActivityFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphMany;

class Activity extends Model
{
    /** @use HasFactory<ActivityFactory> */
    use HasFactory;

    protected $fillable = [
        'volunteer_id',
        'nfp_id',
        'cause',
        'hours',
        'activity_date',
        'description',
        'photo',
        'verified',
        'confirmation_letter',
        'certificate',
    ];

    protected function casts(): array
    {
        return [
            'activity_date' => 'date',
            'verified' => 'boolean',
            'hours' => 'decimal:2',
        ];
    }

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function nfp(): BelongsTo
    {
        return $this->belongsTo(Nfp::class);
    }

    public function taggedVolunteers(): BelongsToMany
    {
        return $this->belongsToMany(Volunteer::class, 'activity_tags', 'activity_id', 'tagged_volunteer_id');
    }

    public function shares(): MorphMany
    {
        return $this->morphMany(Share::class, 'shareable');
    }

    public function inspirations(): HasMany
    {
        return $this->hasMany(Inspiration::class);
    }

    public function certificateUrl(): ?string
    {
        if ($this->certificate === null || $this->certificate === '') {
            return null;
        }

        if (str_starts_with($this->certificate, 'http://') || str_starts_with($this->certificate, 'https://')) {
            return $this->certificate;
        }

        return asset('storage/'.$this->certificate);
    }

    public function recognisedHoursLabel(): string
    {
        $hours = (float) $this->hours;

        return number_format($hours, $hours == floor($hours) ? 0 : 1).' hours';
    }
}
