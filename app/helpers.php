<?php

use App\Models\Activity;
use App\Models\EventPhoto;
use App\Models\Rank;
use Illuminate\Support\Collection;

if (! function_exists('getRankForHours')) {
    /**
     * @param  Collection<int, Rank>  $ranks
     */
    function getRankForHours(Collection $ranks, float $hours): ?Rank
    {
        return $ranks
            ->filter(fn (Rank $rank): bool => (float) $rank->hours_required <= $hours)
            ->sortByDesc('hours_required')
            ->first() ?? $ranks->first();
    }
}

if (! function_exists('getRewards')) {
    function getRewards()
    {
        $activities = Activity::query()
            ->with(['volunteer.company', 'nfp'])
            ->whereNotNull('certificate')
            ->where('verified', true)
            ->latest('created_at')
            ->latest('id')
            ->get();

        $eventPhotos = EventPhoto::query()
            ->where('event_key', EventPhoto::HACKATHON_EVENT)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        $actingVolunteerId = auth()->user()?->volunteer?->id;

        return [
            'activities' => $activities,
            'eventPhotos' => $eventPhotos,
            'actingVolunteerId' => $actingVolunteerId,
        ];
    }
}
