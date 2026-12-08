<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Services\VolunteerProgressService;
use App\Support\CountryContext;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class RegisterController extends Controller
{
    public function volunteer(Request $request, VolunteerProgressService $progress): JsonResponse|RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'job_title' => ['required', 'string', 'max:120'],
            'company' => ['required', 'string', 'max:160'],
            'employee_count' => ['nullable', 'integer', 'min:1'],
            'linkedin' => ['nullable', 'string', 'max:255'],
            'bio' => ['required', 'string', 'max:2000'],
            'region' => ['nullable', Rule::in(CountryContext::VALID)],
            'nfps' => ['nullable', 'array'],
            'nfps.*.name' => ['required', 'string', 'max:160'],
            'nfps.*.website' => ['required', 'string', 'max:255'],
            'nfps.*.hrs' => ['nullable', 'numeric', 'min:0', 'max:9999'],
            'nfps.*.date' => ['nullable', 'date', 'before_or_equal:today'],
        ]);

        $sessionRegion = CountryContext::activeRegion($request);
        $region = CountryContext::normalize($data['region'] ?? $sessionRegion);

        $user = DB::transaction(function () use ($data, $progress, $region) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_VOLUNTEER,
                'region' => $region,
            ]);

            $company = Company::query()->firstOrCreate(
                ['name' => $data['company']],
                [
                    'employee_count' => $data['employee_count'] ?? null,
                    'region' => $region,
                ]
            );

            if (! empty($data['employee_count']) && ! $company->employee_count) {
                $company->update(['employee_count' => $data['employee_count']]);
            }

            $rankId = Rank::query()->where('level', 1)->value('id');

            Volunteer::query()->create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'job_title' => $data['job_title'],
                'company_id' => $company->id,
                'linkedin' => $data['linkedin'] ?? null,
                'bio' => $data['bio'],
                'rank_id' => $rankId,
                'status' => Volunteer::STATUS_ACTIVE,
            ]);

            $volunteer = Volunteer::query()->where('user_id', $user->id)->firstOrFail();

            foreach ($data['nfps'] ?? [] as $nfpEntry) {
                $nfp = Nfp::findOrCreateFromVolunteerEntry(
                    $nfpEntry['name'],
                    $nfpEntry['website'],
                    region: $user->region ?? $region,
                );

                $hours = (float) ($nfpEntry['hrs'] ?? 0);
                if ($hours <= 0) {
                    continue;
                }

                Activity::query()->create([
                    'volunteer_id' => $volunteer->id,
                    'nfp_id' => $nfp->id,
                    'hours' => $hours,
                    'activity_date' => $nfpEntry['date'] ?? now()->toDateString(),
                    'description' => 'Volunteered with '.$nfp->name,
                    'verified' => false,
                ]);
            }

            $progress->sync($volunteer->fresh());

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $regionNotice = $this->syncSignupRegion($request, $region, $sessionRegion);

        $url = $user->dashboardUrl();

        if ($request->expectsJson()) {
            return response()->json([
                'redirect' => $url,
                'notice' => $regionNotice,
            ]);
        }

        return redirect()->to($url);
    }

    public function nfp(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:120'],
            'nfp_name' => ['required', 'string', 'max:160'],
            'description' => ['required', 'string', 'max:600'],
            'website' => ['required', 'string', 'max:255'],
            'cause' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'region' => ['nullable', Rule::in(CountryContext::VALID)],
        ]);

        $sessionRegion = CountryContext::activeRegion($request);
        $region = CountryContext::normalize($data['region'] ?? $sessionRegion);

        $user = DB::transaction(function () use ($data, $region) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_NFP,
                'region' => $region,
            ]);

            Nfp::query()->create([
                'user_id' => $user->id,
                'name' => $data['nfp_name'],
                'website' => Nfp::normalizeWebsite($data['website']),
                'cause' => $data['cause'],
                'description' => $data['description'],
                'region' => $region,
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $this->syncSignupRegion($request, $region, $sessionRegion);

        return redirect()->to($user->dashboardUrl());
    }

    public function company(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'job_title' => ['required', 'string', 'max:120'],
            'company_name' => ['required', 'string', 'max:160'],
            'industry' => ['nullable', 'string', 'max:120'],
            'employee_count' => ['nullable', 'integer', 'min:1'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', Password::min(8)],
            'region' => ['nullable', Rule::in(CountryContext::VALID)],
        ]);

        $sessionRegion = CountryContext::activeRegion($request);
        $region = CountryContext::normalize($data['region'] ?? $sessionRegion);

        $user = DB::transaction(function () use ($data, $region) {
            $user = User::query()->create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => User::ROLE_COMPANY,
                'region' => $region,
            ]);

            $company = Company::query()
                ->where('name', $data['company_name'])
                ->whereNull('user_id')
                ->first();

            $payload = [
                'user_id' => $user->id,
                'name' => $data['company_name'],
                'industry' => $data['industry'] ?? null,
                'employee_count' => $data['employee_count'] ?? null,
                'description' => 'Contact: '.$data['job_title'],
                'region' => $region,
            ];

            if ($company) {
                $company->update($payload);
            } else {
                Company::query()->create($payload);
            }

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();
        $this->syncSignupRegion($request, $region, $sessionRegion);

        return redirect()->to($user->dashboardUrl());
    }

    private function syncSignupRegion(Request $request, string $region, string $sessionRegion): ?string
    {
        CountryContext::setSessionRegion($request, $region);

        if ($region === $sessionRegion) {
            return null;
        }

        $regionName = ucfirst($region);
        $notice = "Your account is registered in {$regionName}. We're redirecting you to the {$regionName} site.";
        $request->session()->flash('region_notice', $notice);

        return $notice;
    }
}
