<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerDocument;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class VolunteerController extends Controller
{
    public function showDocument(Volunteer $volunteer): BinaryFileResponse
    {
        $document = $volunteer->document()->firstOrFail();

        return response()->file(storage_path('app/public/'.$document->path));
    }

    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $volunteers = Volunteer::query()->with(['user:id,name,email', 'company:id,name', 'document'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', "%{$search}%")
                        ->orWhere('job_title', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($userQuery) => $userQuery->where('email', 'like', "%{$search}%"))
                        ->orWhereHas('company', fn ($companyQuery) => $companyQuery->where('name', 'like', "%{$search}%"));
                });
            })->latest()->paginate(10)->withQueryString();

        return view('admin.volunteers.index', compact('volunteers', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.volunteers.create', ['companies' => Company::query()->orderBy('name')->get(['id', 'name'])]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        DB::transaction(function () use ($validated): void {
            $user = User::query()->create([
                'name' => $validated['name'], 'email' => $validated['email'], 'password' => $validated['password'],
                'role' => User::ROLE_VOLUNTEER, 'region' => $validated['region'],
            ]);
            Volunteer::query()->create([
                'user_id' => $user->id, 'name' => $validated['name'], 'job_title' => $validated['job_title'] ?? null,
                'company_id' => $validated['company_id'] ?? null, 'bio' => $validated['bio'] ?? null,
                'total_hours' => $validated['total_hours'] ?? 0,
            ]);
        });

        return redirect()->route('admin.volunteers.index')->with('status', 'Volunteer account created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Volunteer $volunteer): RedirectResponse
    {
        return redirect()->route('admin.volunteers.edit', $volunteer);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Volunteer $volunteer): View
    {
        $volunteer->load('user');

        return view('admin.volunteers.edit', [
            'volunteer' => $volunteer,
            'companies' => Company::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Volunteer $volunteer): RedirectResponse
    {
        $validated = $request->validate($this->rules($volunteer));
        DB::transaction(function () use ($validated, $volunteer): void {
            $user = $volunteer->user ?: User::query()->create([
                'name' => $validated['name'], 'email' => $validated['email'], 'password' => $validated['password'],
                'role' => User::ROLE_VOLUNTEER, 'region' => $validated['region'],
            ]);
            $user->update(['name' => $validated['name'], 'email' => $validated['email'], 'region' => $validated['region']]);
            $volunteer->user()->associate($user);
            $volunteer->update([
                'name' => $validated['name'], 'job_title' => $validated['job_title'] ?? null,
                'company_id' => $validated['company_id'] ?? null, 'bio' => $validated['bio'] ?? null,
                'total_hours' => $validated['total_hours'] ?? 0,
            ]);
            if (! empty($validated['password'])) {
                $user->update(['password' => $validated['password']]);
            }
        });

        return redirect()->route('admin.volunteers.index')->with('status', 'Volunteer account updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Volunteer $volunteer): RedirectResponse
    {
        DB::transaction(function () use ($volunteer): void {
            $user = $volunteer->user;
            $volunteer->delete();
            $user?->delete();
        });

        return redirect()->route('admin.volunteers.index')->with('status', 'Volunteer account deleted.');
    }

    public function updateDocument(Request $request, Volunteer $volunteer): RedirectResponse
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in([
                VolunteerDocument::STATUS_PENDING,
                VolunteerDocument::STATUS_VERIFIED,
                VolunteerDocument::STATUS_REJECTED,
            ])],
        ]);

        $document = $volunteer->document()->firstOrFail();
        $document->update(['status' => $validated['status']]);

        return redirect()->route('admin.volunteers.index')->with('status', 'Volunteer document status updated.');
    }

    private function rules(?Volunteer $volunteer = null): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($volunteer?->user_id)],
            'password' => [! $volunteer || ! $volunteer->user_id ? 'required' : 'nullable', 'string', 'min:8'],
            'region' => ['required', Rule::in(['india', 'australia'])], 'job_title' => ['nullable', 'string', 'max:255'],
            'company_id' => ['nullable', 'exists:companies,id','integer'], 'bio' => ['nullable', 'string', 'max:5000'],
            'total_hours' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
