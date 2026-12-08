<?php

namespace App\Support;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CountryContext
{
    public const INDIA = 'india';

    public const AUSTRALIA = 'australia';

    public const VALID = [self::INDIA, self::AUSTRALIA];

    public static function normalize(?string $region): string
    {
        $region = strtolower(trim((string) ($region ?? '')));

        return in_array($region, self::VALID, true) ? $region : self::INDIA;
    }

    public static function activeRegion(Request $request): string
    {
        return self::normalize($request->session()->get('region', $request->user()?->region ?? self::INDIA));
    }

    public static function setSessionRegion(Request $request, ?string $region): void
    {
        $normalized = self::normalize($region);

        $request->session()->put('region', $normalized);
    }

    public static function applyUsersRegionScope(Builder $query, ?string $region = null): Builder
    {
        $region = self::normalize($region);

        return $query->whereHas('user', fn ($q) => $q->where('region', $region));
    }

    public static function applyEntityRegionScope(Builder $query, ?string $region = null): Builder
    {
        $region = self::normalize($region);

        return $query->where(function (Builder $q) use ($region): void {
            $q->where('region', $region)
                ->orWhereHas('user', fn ($userQuery) => $userQuery->where('region', $region));
        });
    }

    public static function applyActivityRegionScope(Builder $query, ?string $region = null): Builder
    {
        $region = self::normalize($region);

        return $query->where(function (Builder $q) use ($region): void {
            $q->whereHas('volunteer.user', fn ($userQuery) => $userQuery->where('region', $region))
                ->orWhereHas('nfp', fn ($nfpQuery) => $nfpQuery->where('region', $region));
        });
    }
}
