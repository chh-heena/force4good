<?php

namespace App\Models;

use Database\Factories\NfpFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Nfp extends Model
{
    /** @use HasFactory<NfpFactory> */
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'website',
        'cause',
        'description',
        'logo',
        'region',
    ];

    public static function normalizeWebsite(string $website): string
    {
        $website = trim($website);

        if ($website === '') {
            return '';
        }

        if (! preg_match('#^https?://#i', $website)) {
            $website = 'https://'.$website;
        }

        $parts = parse_url($website);
        $host = strtolower((string) ($parts['host'] ?? ''));
        $host = preg_replace('/^www\./', '', $host) ?: $host;

        if ($host === '') {
            return rtrim($website, '/');
        }

        return 'https://'.$host;
    }

    public static function findOrCreateFromVolunteerEntry(string $name, string $website, ?string $cause = null, string $region = 'india'): self
    {
        $normalized = self::normalizeWebsite($website);

        $existing = self::query()->where('website', $normalized)->first();

        if ($existing) {
            return $existing;
        }

        return self::query()->create([
            'name' => $name,
            'website' => $normalized !== '' ? $normalized : null,
            'cause' => $cause,
            'region' => $region,
        ]);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function activities(): HasMany
    {
        return $this->hasMany(Activity::class);
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $initials = '';

        foreach (array_slice($parts, 0, 2) as $part) {
            $initials .= mb_strtoupper(mb_substr($part, 0, 1));
        }

        return $initials !== '' ? $initials : 'N';
    }

    public function donations(): HasMany
    {
        return $this->hasMany(Donation::class);
    }
}
