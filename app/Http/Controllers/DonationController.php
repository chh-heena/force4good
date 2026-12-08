<?php

namespace App\Http\Controllers;

use App\Models\Donation;
use App\Models\Nfp;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class DonationController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $volunteer = $request->user()->volunteer()->firstOrFail();

        $data = $request->validate([
            'nfp_id' => ['nullable', 'integer', 'exists:nfps,id'],
            'nfp_name' => ['nullable', 'string', 'max:160'],
            'nfp_website' => ['required_with:nfp_name', 'nullable', 'string', 'max:255'],
            'amount' => ['required', 'numeric', 'min:1'],
            'donated_at' => ['required', 'date', 'before_or_equal:today'],
        ]);

        $nfpId = $data['nfp_id'] ?? null;

        if (! $nfpId && ! empty($data['nfp_name'])) {
            $nfp = Nfp::findOrCreateFromVolunteerEntry(
                $data['nfp_name'],
                $data['nfp_website'] ?? '',
                region: $volunteer->user?->region ?? 'india',
            );
            $nfpId = $nfp->id;
        }

        Donation::query()->create([
            'volunteer_id' => $volunteer->id,
            'nfp_id' => $nfpId,
            'amount' => $data['amount'],
            'donated_at' => $data['donated_at'],
        ]);

        return redirect()->route('profile')->with('status', 'Donation logged privately.');
    }
}
