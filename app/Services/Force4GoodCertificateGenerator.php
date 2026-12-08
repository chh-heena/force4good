<?php

namespace App\Services;

use App\Models\Activity;
use Illuminate\Support\Facades\Storage;

class Force4GoodCertificateGenerator
{
    public function storeFor(Activity $activity): string
    {
        $activity->loadMissing(['volunteer', 'nfp']);

        $svg = view('certificates.force4good', [
            'volunteerName' => $activity->volunteer?->name ?? 'Volunteer',
            'nfpName' => $activity->nfp?->name ?? 'Force4Good partner',
            'hoursLabel' => $activity->recognisedHoursLabel(),
            'issuedOn' => optional($activity->activity_date)->format('j F Y') ?? now()->format('j F Y'),
        ])->render();

        $path = 'certificates/activity-'.$activity->id.'.svg';
        Storage::disk('public')->put($path, $svg);

        return $path;
    }
}
