<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Nfp;
use App\Models\Volunteer;
use App\Services\VolunteerProgressService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class ActivityController extends Controller
{
    public function store(Request $request, VolunteerProgressService $progress): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        $data = $request->validate([
            'cause' => ['required', 'string', 'max:120'],
            'nfp_id' => ['nullable', 'integer', 'exists:nfps,id'],
            'nfp_name' => ['nullable', 'string', 'max:160'],
            'nfp_website' => ['required_with:nfp_name', 'nullable', 'string', 'max:255'],
            'hours' => ['required', 'numeric', 'min:0.5', 'max:24'],
            'activity_date' => ['required', 'date', 'before_or_equal:today'],
            'description' => ['required', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
            'tagged_volunteer_ids' => ['nullable', 'array'],
            'tagged_volunteer_ids.*' => ['integer', Rule::exists('volunteers', 'id')->whereNot('id', $volunteer->id)],
        ]);

        DB::transaction(function () use ($data, $request, $volunteer, $progress): void {
            $nfpId = $this->resolveNfpId(
                isset($data['nfp_id']) ? (int) $data['nfp_id'] : null,
                $data,
                $volunteer,
            );
            $photoPath = null;

            if ($request->hasFile('photo')) {
                $photoPath = $request->file('photo')->store('activities', 'public');
            }

            $activity = Activity::query()->create([
                'volunteer_id' => $volunteer->id,
                'nfp_id' => $nfpId,
                'cause' => $data['cause'],
                'hours' => $data['hours'],
                'activity_date' => $data['activity_date'],
                'description' => $data['description'],
                'photo' => $photoPath,
                'verified' => false,
            ]);

            if (! empty($data['tagged_volunteer_ids'])) {
                $activity->taggedVolunteers()->sync($data['tagged_volunteer_ids']);
            }

            $progress->sync($volunteer->fresh());
        });

        return redirect()->route('profile')->with('status', 'Activity posted successfully.');
    }

    public function update(Request $request, Activity $activity, VolunteerProgressService $progress): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        if ($activity->volunteer_id !== $volunteer->id) {
            abort(404);
        }

        $data = $request->validate([
            'cause' => ['sometimes', 'required', 'string', 'max:120'],
            'nfp_id' => ['nullable', 'integer', 'exists:nfps,id'],
            'nfp_name' => ['nullable', 'string', 'max:160'],
            'nfp_website' => ['required_with:nfp_name', 'nullable', 'string', 'max:255'],
            'hours' => ['sometimes', 'required', 'numeric', 'min:0.5', 'max:24'],
            'activity_date' => ['sometimes', 'required', 'date', 'before_or_equal:today'],
            'description' => ['sometimes', 'required', 'string', 'max:2000'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
            'tagged_volunteer_ids' => ['nullable', 'array'],
            'tagged_volunteer_ids.*' => ['integer', Rule::exists('volunteers', 'id')->whereNot('id', $volunteer->id)],
        ]);

        DB::transaction(function () use ($data, $request, $activity, $volunteer, $progress): void {
            $nfpId = $this->resolveNfpId(
                isset($data['nfp_id']) ? (int) $data['nfp_id'] : null,
                $data + ['cause' => $activity->cause],
                $volunteer,
            );

            $photoPath = $activity->photo;

            if ($request->hasFile('photo')) {
                if ($photoPath) {
                    Storage::disk('public')->delete($photoPath);
                }
                $photoPath = $request->file('photo')->store('activities', 'public');
            }

            $activity->update([
                'cause' => $data['cause'] ?? $activity->cause,
                'nfp_id' => $nfpId ?? $activity->nfp_id,
                'hours' => $data['hours'] ?? $activity->hours,
                'activity_date' => $data['activity_date'] ?? $activity->activity_date,
                'description' => $data['description'] ?? $activity->description,
                'photo' => $photoPath,
            ]);

            if (array_key_exists('tagged_volunteer_ids', $data)) {
                $activity->taggedVolunteers()->sync($data['tagged_volunteer_ids'] ?? []);
            }

            $progress->sync($volunteer->fresh());
        });

        return redirect()->route('profile')->with('status', 'Activity updated.');
    }

    public function destroy(Request $request, Activity $activity, VolunteerProgressService $progress): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        if ($activity->volunteer_id !== $volunteer->id) {
            abort(404);
        }

        $photoPath = $activity->photo;

        DB::transaction(function () use ($activity, $volunteer, $progress): void {
            $activity->shares()->delete();
            $activity->delete();
            $progress->sync($volunteer);
        });

        if ($photoPath) {
            Storage::disk('public')->delete($photoPath);
        }

        return redirect()->route('profile')->with('status', 'Activity deleted.');
    }

    /**
     * @param  array{nfp_name?: string, nfp_website?: string, cause?: string|null}  $data
     */
    private function resolveNfpId(?int $nfpId, array $data, Volunteer $volunteer): ?int
    {
        if ($nfpId !== null && $nfpId > 0) {
            return $nfpId;
        }

        if (! empty($data['nfp_name'])) {
            return Nfp::findOrCreateFromVolunteerEntry(
                $data['nfp_name'],
                $data['nfp_website'] ?? '',
                $data['cause'] ?? null,
                $volunteer->user?->region ?? 'india',
            )->id;
        }

        return null;
    }
}
