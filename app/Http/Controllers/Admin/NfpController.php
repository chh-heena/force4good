<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Nfp;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class NfpController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $nfps = Nfp::query()->with('user:id,name,email')->when($search !== '', fn ($query) => $query->where(function ($query) use ($search): void {
            $query->where('name', 'like', "%{$search}%")->orWhere('cause', 'like', "%{$search}%")
                ->orWhereHas('user', fn ($userQuery) => $userQuery->where('email', 'like', "%{$search}%"));
        }))->latest()->paginate(10)->withQueryString();

        return view('admin.nfps.index', compact('nfps', 'search'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        return view('admin.nfps.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate($this->rules());
        DB::transaction(function () use ($validated): void {
            $user = User::query()->create(['name' => $validated['contact_name'], 'email' => $validated['email'], 'password' => $validated['password'], 'role' => User::ROLE_NFP, 'region' => $validated['region']]);
            Nfp::query()->create(['user_id' => $user->id, 'name' => $validated['name'], 'cause' => $validated['cause'] ?? null, 'description' => $validated['description'] ?? null, 'region' => $validated['region']]);
        });

        return redirect()->route('admin.nfps.index')->with('status', 'NFP account created.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Nfp $nfp): RedirectResponse
    {
        return redirect()->route('admin.nfps.edit', $nfp);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Nfp $nfp): View
    {
        $nfp->load('user');

        return view('admin.nfps.edit', compact('nfp'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Nfp $nfp): RedirectResponse
    {
        $validated = $request->validate($this->rules($nfp));
        DB::transaction(function () use ($validated, $nfp): void {
            $user = $nfp->user ?: User::query()->create(['name' => $validated['contact_name'], 'email' => $validated['email'], 'password' => $validated['password'], 'role' => User::ROLE_NFP, 'region' => $validated['region']]);
            $user->update(['name' => $validated['contact_name'], 'email' => $validated['email'], 'region' => $validated['region']]);
            $nfp->user()->associate($user);
            $nfp->update(['name' => $validated['name'], 'cause' => $validated['cause'] ?? null, 'description' => $validated['description'] ?? null, 'region' => $validated['region']]);
            if (! empty($validated['password'])) {
                $user->update(['password' => $validated['password']]);
            }
        });

        return redirect()->route('admin.nfps.index')->with('status', 'NFP account updated.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Nfp $nfp): RedirectResponse
    {
        DB::transaction(function () use ($nfp): void {
            $user = $nfp->user;
            $nfp->delete();
            $user?->delete();
        });

        return redirect()->route('admin.nfps.index')->with('status', 'NFP account deleted.');
    }

    private function rules(?Nfp $nfp = null): array
    {
        return ['name' => ['required', 'string', 'max:255'], 'contact_name' => ['required', 'string', 'max:255'], 'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($nfp?->user_id)], 'password' => [! $nfp || ! $nfp->user_id ? 'required' : 'nullable', 'string', 'min:8'], 'region' => ['required', Rule::in(['india', 'australia'])], 'cause' => ['nullable', 'string', 'max:255'], 'description' => ['nullable', 'string', 'max:5000']];
    }
}
