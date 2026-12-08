<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\RewardsEnquiry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class RewardsEnquiryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $enquiries = RewardsEnquiry::query()->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
            $query->where('name', 'like', "%{$search}%")->orWhere('company', 'like', "%{$search}%")
                ->orWhere('email', 'like', "%{$search}%");
        }))->latest()->paginate(10)->withQueryString();

        return view('admin.enquiries.index', compact('enquiries', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.enquiries.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $enquiry = RewardsEnquiry::query()->create($request->validate($this->rules()));

        return redirect()->route('admin.enquiries.index')->with('status', "Enquiry #{$enquiry->id} created.");
    }

    /**
     * Display the specified resource.
     */
    public function show(RewardsEnquiry $enquiry): RedirectResponse
    {
        return redirect()->route('admin.enquiries.edit', $enquiry);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(RewardsEnquiry $enquiry): View
    {
        return view('admin.enquiries.edit', compact('enquiry'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, RewardsEnquiry $enquiry): RedirectResponse
    {
        $enquiry->update($request->validate($this->rules()));

        return redirect()->route('admin.enquiries.index')->with('status', "Enquiry #{$enquiry->id} updated.");
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(RewardsEnquiry $enquiry): RedirectResponse
    {
        $enquiry->delete();

        return redirect()->route('admin.enquiries.index')->with('status', 'Corporate enquiry deleted.');
    }

    private function rules(): array
    {
        return ['name' => ['required', 'string', 'max:255'], 'job_title' => ['nullable', 'string', 'max:255'], 'company' => ['nullable', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255'], 'phone' => ['nullable', 'string', 'max:50'], 'status' => ['required', Rule::in(['new', 'contacted', 'converted'])]];
    }
}
