<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Company;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class CompanyController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $companies = Company::query()->with('user:id,name,email')
            ->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
                $query->where('name', 'like', "%{$search}%")->orWhere('industry', 'like', "%{$search}%")
                    ->orWhereHas('user', fn ($userQuery) => $userQuery->where('email', 'like', "%{$search}%"));
            }))->latest()->paginate(10)->withQueryString();

        return view('admin.companies.index', compact('companies', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.companies.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        DB::transaction(function () use ($validated): void {
            $user = User::query()->create(['name' => $validated['contact_name'], 'email' => $validated['email'], 'password' => $validated['password'], 'role' => User::ROLE_COMPANY, 'region' => $validated['region']]);
            Company::query()->create(['user_id' => $user->id, 'name' => $validated['name'], 'industry' => $validated['industry'] ?? null, 'employee_count' => $validated['employee_count'] ?? null, 'description' => $validated['description'] ?? null, 'region' => $validated['region']]);
        });

        return redirect()->route('admin.companies.index')->with('status', 'Company account created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Company $company): RedirectResponse
    {
        return redirect()->route('admin.companies.edit', $company);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Company $company): View
    {
        $company->load('user');

        return view('admin.companies.edit', compact('company'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Company $company): RedirectResponse
    {
        $validated = $request->validate($this->rules($company));
        DB::transaction(function () use ($validated, $company): void {
            $user = $company->user ?: User::query()->create(['name' => $validated['contact_name'], 'email' => $validated['email'], 'password' => $validated['password'], 'role' => User::ROLE_COMPANY, 'region' => $validated['region']]);
            $user->update(['name' => $validated['contact_name'], 'email' => $validated['email'], 'region' => $validated['region']]);
            $company->user()->associate($user);
            $company->update(['name' => $validated['name'], 'industry' => $validated['industry'] ?? null, 'employee_count' => $validated['employee_count'] ?? null, 'description' => $validated['description'] ?? null, 'region' => $validated['region']]);
            if (! empty($validated['password'])) {
                $user->update(['password' => $validated['password']]);
            }
        });

        return redirect()->route('admin.companies.index')->with('status', 'Company account updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Company $company): RedirectResponse
    {
        DB::transaction(function () use ($company): void {
            $user = $company->user;
            $company->delete();
            $user?->delete();
        });

        return redirect()->route('admin.companies.index')->with('status', 'Company account deleted.');
    }

    private function rules(?Company $company = null): array
    {
        return ['name' => ['required', 'string', 'max:255'], 'contact_name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($company?->user_id)], 'password' => [! $company || ! $company->user_id ? 'required' : 'nullable', 'string', 'min:8'], 'region' => ['required', Rule::in(['india', 'australia'])], 'industry' => ['nullable', 'string', 'max:255'], 'employee_count' => ['nullable', 'integer', 'min:0'], 'description' => ['nullable', 'string', 'max:5000']];
    }
}
