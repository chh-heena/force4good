<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ContactEnquiry;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class EngagementEnquiryController extends Controller
{
    private const TYPES = [
        ContactEnquiry::TYPE_BRAND_ENGAGEMENT,
        ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT,
        ContactEnquiry::TYPE_FEEDBACK,
    ];

    public function index(Request $request): View
    {
        $type = $this->validatedType($request->query('type', ContactEnquiry::TYPE_BRAND_ENGAGEMENT));
        $search = $request->string('search')->trim()->toString();
        $enquiries = ContactEnquiry::query()
            ->where('type', $type)
            ->when($search !== '', function (Builder $query) use ($search): void {
                $query->where(function (Builder $query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('email', 'like', "%{$search}%")
                        ->orWhere('message', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->paginate(10)
            ->withQueryString();

        [$title] = $this->pageDetails($type);

        return view('admin.engagement-enquiries.index', [
            'title' => $title,
            'type' => $type,
            'enquiries' => $enquiries,
            'search' => $search,
            'statuses' => $this->statusesForType($type),
            'listingRoute' => 'admin.engagement-enquiries.index',
            'createRoute' => 'admin.engagement-enquiries.create',
            'editRoute' => 'admin.engagement-enquiries.edit',
            'deleteRoute' => 'admin.engagement-enquiries.destroy',
        ]);
    }

    public function create(Request $request): View
    {
        $type = $this->validatedType($request->query('type', ContactEnquiry::TYPE_BRAND_ENGAGEMENT));

        return $this->form($type);
    }

    public function store(Request $request): RedirectResponse
    {
        $type = $this->validatedType($request->input('type'));
        $data = $this->validatedData($request, $type);
        $data['type'] = $type;
        ContactEnquiry::query()->create($data);

        return $this->redirectToIndex($type)->with('status', 'Enquiry created.');
    }

    public function edit(ContactEnquiry $contactEnquiry): View
    {
        $type = $this->validatedType($contactEnquiry->type);

        return $this->form($type, $contactEnquiry);
    }

    public function update(Request $request, ContactEnquiry $contactEnquiry): RedirectResponse
    {
        $type = $this->validatedType($contactEnquiry->type);
        $contactEnquiry->update($this->validatedData($request, $type));

        return $this->redirectToIndex($type)->with('status', 'Enquiry updated.');
    }

    public function destroy(ContactEnquiry $contactEnquiry): RedirectResponse
    {
        $type = $this->validatedType($contactEnquiry->type);
        $contactEnquiry->delete();

        return $this->redirectToIndex($type)->with('status', 'Enquiry deleted.');
    }

    private function form(string $type, ?ContactEnquiry $contactEnquiry = null): View
    {
        [$title] = $this->pageDetails($type);

        return view('admin.engagement-enquiries.form', [
            'title' => $title,
            'type' => $type,
            'contactEnquiry' => $contactEnquiry,
            'statuses' => $this->statusesForType($type),
            'listingRoute' => 'admin.engagement-enquiries.index',
            'submitRoute' => $contactEnquiry === null
                ? 'admin.engagement-enquiries.store'
                : 'admin.engagement-enquiries.update',
        ]);
    }

    private function validatedData(Request $request, string $type): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255'],
            'message' => ['required', 'string', 'max:5000'],
            'status' => ['required', Rule::in(array_keys($this->statusesForType($type)))],
        ]);
    }

    private function validatedType(mixed $type): string
    {
        abort_unless(in_array($type, self::TYPES, true), 404);

        return $type;
    }

    private function statusesForType(string $type): array
    {
        return $type === ContactEnquiry::TYPE_FEEDBACK
            ? ContactEnquiry::FEEDBACK_STATUSES
            : ContactEnquiry::STATUSES;
    }

    private function redirectToIndex(string $type): RedirectResponse
    {
        return redirect()->route('admin.engagement-enquiries.index', ['type' => $type]);
    }

    /** @return array{string} */
    private function pageDetails(string $type): array
    {
        return match ($type) {
            ContactEnquiry::TYPE_BRAND_ENGAGEMENT => ['Brand Engagement Enquiries'],
            ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT => ['Employee Engagement Enquiries'],
            ContactEnquiry::TYPE_FEEDBACK => ['Feedback Enquiries'],
        };
    }
}
