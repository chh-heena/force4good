<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Share;
use App\Models\Volunteer;
use App\Models\VolunteerPhoto;
use App\Services\VolunteerProgressService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ShareController extends Controller
{
    public function store(Request $request, VolunteerProgressService $progress): JsonResponse
    {
        $data = $request->validate([
            'platform' => ['required', 'string', Rule::in(['linkedin', 'instagram', 'facebook', 'x', 'whatsapp', 'copy'])],
            'shareable_type' => ['required', 'string', Rule::in(['activity', 'volunteer', 'gallery_photo'])],
            'shareable_id' => ['required', 'integer'],
        ]);

        $shareable = match ($data['shareable_type']) {
            'activity' => Activity::query()->findOrFail($data['shareable_id']),
            'volunteer' => Volunteer::query()->findOrFail($data['shareable_id']),
            'gallery_photo' => VolunteerPhoto::query()->findOrFail($data['shareable_id']),
        };

        Share::query()->create([
            'user_id' => $request->user()->id,
            'platform' => $data['platform'],
            'shareable_type' => $shareable::class,
            'shareable_id' => $shareable->id,
        ]);

        if ($request->user()->isVolunteer() && $request->user()->volunteer) {
            $progress->sync($request->user()->volunteer);
        }

        return response()->json(['ok' => true]);
    }
}
