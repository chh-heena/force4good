<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Inspiration;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InspirationController extends Controller
{
    public function toggle(Request $request, Activity $activity): JsonResponse
    {
        $existing = Inspiration::query()
            ->where('user_id', $request->user()->id)
            ->where('activity_id', $activity->id)
            ->first();

        if ($existing) {
            $existing->delete();
            $inspired = false;
        } else {
            Inspiration::query()->create([
                'user_id' => $request->user()->id,
                'activity_id' => $activity->id,
            ]);
            $inspired = true;
        }

        return response()->json([
            'inspired' => $inspired,
            'count' => $activity->inspirations()->count(),
        ]);
    }
}
