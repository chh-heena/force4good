<?php

namespace App\Http\Controllers;

use App\Models\RewardsEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class RewardsEnquiryPublicController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'email' => ['required', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:40'],
        ]);

        RewardsEnquiry::query()->create([
            ...$data,
            'status' => 'new',
        ]);

        return redirect()->route('rewards','#contact')->with('status', 'Thank you! We will be in touch within 2 business days.');
    }
}
