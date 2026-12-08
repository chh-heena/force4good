<?php

namespace App\Http\Controllers;

use App\Models\Company;
use App\Models\Volunteer;
use App\Models\VolunteerDocument;
use App\Models\VolunteerPhoto;
use App\Notifications\GalleryTagNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class ProfileController extends Controller
{
    public function showDocument(Request $request): BinaryFileResponse
    {
        $document = $request->user()->volunteer()->firstOrFail()->document()->firstOrFail();

        return response()->file(Storage::disk('public')->path($document->path));
    }

    public function storeDocument(Request $request): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->with('document')->firstOrFail();
        $document = $volunteer->document;

        abort_unless($document === null || $document->isRejected(), 403, 'This document cannot be replaced yet.');

        $data = $request->validate([
            'document' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:10240'],
        ]);

        if ($document) {
            Storage::disk('public')->delete($document->path);
        }

        VolunteerDocument::query()->updateOrCreate(
            ['volunteer_id' => $volunteer->id],
            [
                'path' => $data['document']->store('volunteer-documents', 'public'),
                'status' => VolunteerDocument::STATUS_PENDING,
            ]
        );

        return redirect()->route('profile')->with('status', 'Document uploaded and awaiting verification.');
    }

    public function update(Request $request): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'job_title' => ['nullable', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:160'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'bio' => ['nullable', 'string', 'max:2000'],
        ]);

        $companyId = $volunteer->company_id;

        if (! empty($data['company'])) {
            $company = Company::query()->firstOrCreate(
                ['name' => $data['company']],
                ['region' => $request->user()->region ?? 'india']
            );
            $companyId = $company->id;
        }

        $volunteer->update([
            'name' => $data['name'],
            'job_title' => $data['job_title'] ?? null,
            'company_id' => $companyId,
            'linkedin' => $data['linkedin'] ?? null,
            'bio' => $data['bio'] ?? null,
        ]);

        $request->user()->update(['name' => $data['name']]);

        return redirect()->route('profile')->with('status', 'Profile updated.');
    }

    public function storeGallery(Request $request): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        $data = $request->validate([
            'images' => ['required', 'array', 'max:10'],
            'images.*' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:10240'],
            'tagged_volunteer_ids' => ['nullable', 'array'],
            'tagged_volunteer_ids.*' => ['integer', Rule::exists('volunteers', 'id')->whereNot('id', $volunteer->id)],
        ], [
            'images.max' => 'A photo post can contain up to 10 photos.',
        ]);

        $galleryPostId = (string) Str::uuid();
        $taggedVolunteerIds = $data['tagged_volunteer_ids'] ?? [];
        $taggedVolunteers = $taggedVolunteerIds
            ? Volunteer::query()->with('user')->whereIn('id', $taggedVolunteerIds)->get()
            : collect();
        $notificationPhoto = null;

        foreach ($request->file('images', []) as $imageFile) {
            $path = $imageFile->store('volunteer-photos', 'public');
            $photo = VolunteerPhoto::query()->create([
                'volunteer_id' => $volunteer->id,
                'gallery_post_id' => $galleryPostId,
                'path' => $path,
            ]);

            if ($taggedVolunteerIds) {
                $photo->taggedVolunteers()->sync($taggedVolunteerIds);
            }

            if ($notificationPhoto === null) {
                $notificationPhoto = $photo;
            }
        }

        foreach ($taggedVolunteers as $taggedVolunteer) {
            if ($taggedVolunteer->user) {
                $taggedVolunteer->user->notify(new GalleryTagNotification($volunteer, $notificationPhoto));
            }
        }

        return redirect()->route('profile')->with('status', 'Volunteer gallery updated.');
    }

    public function destroyGalleryPhoto(Request $request, VolunteerPhoto $photo): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        abort_unless($photo->volunteer_id === $volunteer->id, 403);

        $postPhotos = $photo->gallery_post_id !== null
            ? $volunteer->galleryPhotos()->where('gallery_post_id', $photo->gallery_post_id)->get()
            : collect([$photo]);

        foreach ($postPhotos as $postPhoto) {
            Storage::disk('public')->delete($postPhoto->path);
            $postPhoto->delete();
        }

        return redirect()->route('profile')->with('status', 'Photo post deleted.');
    }
}
