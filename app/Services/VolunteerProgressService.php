<?php

namespace App\Services;

use App\Models\Rank;
use App\Models\Share;
use App\Models\Volunteer;

class VolunteerProgressService
{
    public function sync(Volunteer $volunteer): void
    {
        $totalHours = (float) $volunteer->activities()->sum('hours');
        $shareCount = Share::query()
            ->where('user_id', $volunteer->user_id)
            ->count();

        $rank = Rank::query()
            ->orderByDesc('level')
            ->get()
            ->first(function (Rank $rank) use ($totalHours, $shareCount): bool {
                $hoursOk = $rank->hours_required <= 0 || $totalHours >= $rank->hours_required;
                $sharesOk = $rank->shares_required <= 0 || $shareCount >= $rank->shares_required;

                return $hoursOk && $sharesOk;
            });

        $volunteer->update([
            'total_hours' => $totalHours,
            'rank_id' => $rank?->id ?? Rank::query()->where('level', 1)->value('id'),
        ]);
    }
}
