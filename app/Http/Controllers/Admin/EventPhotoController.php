<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EventPhoto;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class EventPhotoController extends Controller
{
    public function index(): View
    {
        $photos = EventPhoto::query()
            ->where('event_key', EventPhoto::HACKATHON_EVENT)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('admin.event-photos.index', compact('photos'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'photo' => ['required', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(10 * 1024)],
            'caption' => ['nullable', 'string', 'max:255'],
        ]);

        $maxOrder = (int) EventPhoto::query()->where('event_key', EventPhoto::HACKATHON_EVENT)->max('sort_order');

        EventPhoto::query()->create([
            'event_key' => EventPhoto::HACKATHON_EVENT,
            'path' => $request->file('photo')->store('event-photos', 'public'),
            'caption' => $data['caption'] ?? null,
            'sort_order' => $maxOrder + 1,
        ]);

        return redirect()->route('admin.event-photos.index')->with('status', 'Event photo uploaded.');
    }

    public function destroy(EventPhoto $eventPhoto): RedirectResponse
    {
        Storage::disk('public')->delete($eventPhoto->path);
        $eventPhoto->delete();

        return redirect()->route('admin.event-photos.index')->with('status', 'Event photo removed.');
    }
}
