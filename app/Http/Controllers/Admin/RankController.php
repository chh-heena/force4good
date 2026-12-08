<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Rank;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class RankController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $ranks = Rank::query()
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('kit_item', 'like', "%{$search}%");
                });
            })
            ->orderBy('level')
            ->paginate(10)
            ->withQueryString();

        return view('admin.ranks.index', compact('ranks', 'search'));
    }

    public function create(): View
    {
        return view('admin.ranks.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());

        Rank::query()->create([
            'level' => $validated['level'],
            'name' => $validated['name'],
            'image' => $request->hasFile('image') ? $this->storeImage($request) : null,
            'background_color' => $validated['background_color'] ?? null,
            'kit_item' => $validated['kit_item'] ?? null,
            'hours_required' => $validated['hours_required'] ?? 0,
            'shares_required' => $validated['shares_required'] ?? 0,
        ]);

        return redirect()->route('admin.ranks.index')->with('status', 'Rank created.');
    }

    public function show(Rank $rank): RedirectResponse
    {
        return redirect()->route('admin.ranks.edit', $rank);
    }

    public function edit(Rank $rank): View
    {
        return view('admin.ranks.edit', compact('rank'));
    }

    public function update(Request $request, Rank $rank): RedirectResponse
    {
        $validated = $request->validate($this->rules($rank));
        $data = [
            'level' => $validated['level'],
            'name' => $validated['name'],
            'kit_item' => $validated['kit_item'] ?? null,
            'hours_required' => $validated['hours_required'] ?? 0,
            'shares_required' => $validated['shares_required'] ?? 0,
            'background_color' => $validated['background_color'] ?? null,
        ];

        if ($request->hasFile('image')) {
            $data['image'] = $this->storeImage($request);

            if ($rank->image && ! str_starts_with($rank->image, 'http://') && ! str_starts_with($rank->image, 'https://')) {
                Storage::disk('public')->delete($rank->image);
            }
        }

        $rank->update($data);

        return redirect()->route('admin.ranks.index')->with('status', 'Rank updated.');
    }

    public function destroy(Rank $rank): RedirectResponse
    {
        if ($rank->image && ! str_starts_with($rank->image, 'http://') && ! str_starts_with($rank->image, 'https://')) {
            Storage::disk('public')->delete($rank->image);
        }

        $rank->delete();

        return redirect()->route('admin.ranks.index')->with('status', 'Rank deleted.');
    }

    private function rules(?Rank $rank = null): array
    {
        return [
            'level' => ['required', 'integer', 'min:1', Rule::unique('ranks', 'level')->ignore($rank)],
            'name' => ['required', 'string', 'max:255'],
            'image' => ['nullable', File::image()->types(['jpg', 'jpeg', 'png', 'webp'])->max(5 * 1024)],
            'background_color' => ['nullable', 'regex:/^#[0-9A-Fa-f]{6}$/'],
            'kit_item' => ['nullable', 'string', 'max:255'],
            'hours_required' => ['nullable', 'integer', 'min:0'],
            'shares_required' => ['nullable', 'integer', 'min:0'],
        ];
    }

    private function storeImage(Request $request): string
    {
        return $request->file('image')->store('ranks', 'public');
    }
}
