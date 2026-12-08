<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Donation;
use App\Models\EventPhoto;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\Share;
use App\Models\Volunteer;
use App\Support\CountryContext;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PageController extends Controller
{
    public function selectCountry(): View
    {
        return view('pages.select-country');
    }

    public function storeSelectedCountry(Request $request): RedirectResponse
    {
        $region = CountryContext::normalize($request->input('region'));
        CountryContext::setSessionRegion($request, $region);

        return redirect()->route('home');
    }

    public function home(Request $request): View
    {
        return $this->feed($request);
    }

    public function feed(Request $request): View
    {
        $cause = $request->string('cause')->toString();
        $search = $request->string('q')->toString();
        $region = CountryContext::activeRegion($request);

        $activities = Activity::query()
            ->with(['volunteer.company', 'volunteer.document', 'nfp', 'taggedVolunteers'])
            ->withCount('inspirations')
            ->when(auth()->check(), function ($query): void {
                $query->withExists([
                    'inspirations as inspired_by_user' => fn ($q) => $q->where('user_id', auth()->id()),
                ]);
            })
            ->when($region !== '', fn ($query) => CountryContext::applyActivityRegionScope($query, $region))
            ->when($cause !== '' && $cause !== 'all', fn ($query) => $query->where('cause', 'like', '%'.$cause.'%'))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('description', 'like', '%'.$search.'%')
                        ->orWhere('cause', 'like', '%'.$search.'%')
                        ->orWhereHas('volunteer', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('nfp', fn ($q) => $q->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->latest('created_at')
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('pages.feed', [
            'activities' => $activities,
            'cause' => $cause !== '' ? $cause : 'all',
            'search' => $search,
        ]);
    }

    public function volunteers(Request $request): View
    {
        $view = $request->string('view')->toString() ?: 'companies';
        $search = trim($request->string('q')->toString());
        $region = CountryContext::activeRegion($request);

        $companies = Company::query()
            ->when($region !== '', fn ($query) => CountryContext::applyEntityRegionScope($query, $region))
            ->has('volunteers')
            ->with(['volunteers' => fn ($q) => $q->with('rank')->orderBy('name')])
            ->withCount('volunteers')
            ->withSum('volunteers as total_hours', 'total_hours')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('industry', 'like', '%'.$search.'%')
                        ->orWhereHas('volunteers', function ($q) use ($search): void {
                            $q->where('name', 'like', '%'.$search.'%')
                                ->orWhere('job_title', 'like', '%'.$search.'%');
                        });
                });
            })
            ->orderBy('name')
            ->get();

        if ($search !== '') {
            $needle = mb_strtolower($search);
            $companies->each(function (Company $company) use ($needle): void {
                $matchesCompany = str_contains(mb_strtolower($company->name), $needle)
                    || str_contains(mb_strtolower((string) $company->industry), $needle);

                if ($matchesCompany) {
                    return;
                }

                $company->setRelation(
                    'volunteers',
                    $company->volunteers
                        ->filter(fn (Volunteer $volunteer): bool => str_contains(mb_strtolower($volunteer->name), $needle)
                            || str_contains(mb_strtolower((string) $volunteer->job_title), $needle))
                        ->values()
                );
            });
        }

        $volunteerRows = Volunteer::query()
            ->with(['company', 'rank', 'activities.nfp'])
            ->when($region !== '', fn ($query) => CountryContext::applyUsersRegionScope($query, $region))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('job_title', 'like', '%'.$search.'%')
                        ->orWhereHas('company', fn ($q) => $q->where('name', 'like', '%'.$search.'%'))
                        ->orWhereHas('activities.nfp', fn ($q) => $q->where('name', 'like', '%'.$search.'%'));
                });
            })
            ->orderBy('name')
            ->get();

        $nfps = Nfp::query()
            ->withCount('activities')
            ->withSum('activities as total_hours', 'hours')
            ->when($region !== '', fn ($query) => CountryContext::applyEntityRegionScope($query, $region))
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('name', 'like', '%'.$search.'%')
                        ->orWhere('cause', 'like', '%'.$search.'%')
                        ->orWhereHas('activities.volunteer', function ($q) use ($search): void {
                            $q->where('name', 'like', '%'.$search.'%')
                                ->orWhere('job_title', 'like', '%'.$search.'%');
                        });
                });
            })
            ->orderBy('name')
            ->get();

        return view('pages.volunteers', compact('companies', 'volunteerRows', 'nfps', 'view', 'search'));
    }

    public function volunteerShow(Request $request, Volunteer $volunteer): View
    {
        $region = CountryContext::activeRegion($request);

        if ($volunteer->user?->region !== $region) {
            abort(404);
        }

        $volunteer->load(['company', 'rank', 'activities.nfp', 'activities.taggedVolunteers']);

        $shareCounts = Share::query()
            ->where('user_id', $volunteer->user_id)
            ->select('platform', DB::raw('count(*) as total'))
            ->groupBy('platform')
            ->pluck('total', 'platform');

        $galleryPhotos = $volunteer->galleryPhotos()->with('taggedVolunteers')->latest()->get();

        return view('pages.profile', [
            'volunteer' => $volunteer,
            'activities' => $volunteer->activities()->with(['nfp', 'taggedVolunteers'])->latest('created_at')->latest('id')->get(),
            'donations' => collect(),
            'nfps' => Nfp::query()->orderBy('name')->get(['id', 'name', 'cause']),
            'taggableVolunteers' => Volunteer::query()
                ->with('user:id,email')
                ->whereKeyNot($volunteer->id)
                ->orderBy('name')
                ->limit(50)
                ->get(['id', 'name', 'user_id', 'company_id']),
            'ranks' => Rank::query()->orderBy('level')->get(),
            'shareCounts' => $shareCounts,
            'galleryPhotos' => $galleryPhotos,
            'isOwner' => false,
        ]);
    }

    public function leaderboard(Request $request): View
    {
        $period = $request->string('period')->toString() ?: 'all';
        $region = CountryContext::activeRegion($request);

        $volunteersQuery = Volunteer::query()->with([
            'company',
            'rank',
            'activities' => fn ($query) => $query->select(['id', 'volunteer_id', 'nfp_id'])
                ->with('nfp:id,name'),
        ])->whereHas('user', fn ($query) => $query->where('region', $region));

        if ($period !== 'all') {
            $since = match ($period) {
                'month' => now()->subMonth(),
                'year' => now()->subYear(),
                default => null,
            };

            if ($since) {
                $volunteersQuery
                    ->withSum(['activities as period_hours' => fn ($q) => $q->where('activity_date', '>=', $since)], 'hours')
                    ->orderByDesc('period_hours')
                    ->orderBy('name');
            }
        } else {
            $volunteersQuery
                ->orderByDesc('total_hours')
                ->orderBy('name');
        }

        $volunteers = $volunteersQuery->limit(50)->get();

        $companies = Company::query()
            ->when($region !== '', fn ($query) => CountryContext::applyEntityRegionScope($query, $region))
            ->withSum('volunteers as total_hours', 'total_hours')
            ->withCount('volunteers')
            ->orderByDesc('total_hours')
            ->limit(20)
            ->get();

        return view('pages.leaderboard', compact('volunteers', 'companies', 'period'));
    }

    public function rewards(): View
    {
        $ranks = Rank::query()->orderBy('level')->get();

        return view('pages.rewards', compact('ranks'));
    }

    public function about(): View
    {
        return view('pages.about');
    }

    public function employeeEngagement(): View
    {
        return view('pages.employee-engagement');
    }

    public function brandEngagement(): View
    {
        return view('pages.brand-engagement');
    }

    public function problems(): View
    {
        return view('pages.problems');
    }

    public function opportunities(): View
    {
        return view('pages.opportunities');
    }

    public function volunteerJoin(): View
    {
        $forcePreview = Volunteer::query()
            ->with('company')
            ->orderByDesc('total_hours')
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('pages.volunteer-join', [
            'forcePreview' => $forcePreview,
            'forceVolunteerCount' => Volunteer::query()->count(),
        ]);
    }

    public function profile(Request $request): View
    {
        $volunteer = $request->user()->volunteer()
            ->with(['company', 'rank', 'document'])
            ->firstOrFail();
        // dd($volunteer);
        $activities = $volunteer->activities()
            ->with(['nfp', 'taggedVolunteers'])
            ->latest('created_at')
            ->latest('id')
            ->get();

        $donations = $volunteer->donations()
            ->with('nfp')
            ->latest('donated_at')
            ->get();

        $shareCounts = Share::query()
            ->where('user_id', $volunteer->user_id)
            ->select('platform', DB::raw('count(*) as total'))
            ->groupBy('platform')
            ->pluck('total', 'platform');

        $galleryPhotos = $volunteer->galleryPhotos()->with('taggedVolunteers')->latest()->get();

        return view('pages.profile', [
            'volunteer' => $volunteer,
            'activities' => $activities,
            'donations' => $donations,
            'nfps' => Nfp::query()->orderBy('name')->get(['id', 'name', 'cause']),
            'taggableVolunteers' => Volunteer::query()
                ->with('user:id,email')
                ->whereKeyNot($volunteer->id)
                ->orderBy('name')
                ->get(['id', 'name', 'user_id']),
            'ranks' => Rank::query()->orderBy('level')->get(),
            'shareCounts' => $shareCounts,
            'galleryPhotos' => $galleryPhotos,
            'isOwner' => true,
        ]);
    }

    public function nfpDashboard(Request $request): View
    {
        $nfp = $request->user()->nfp()->firstOrFail();
        $region = CountryContext::activeRegion($request);

        $activities = Activity::query()
            ->with('volunteer.company')
            ->where('nfp_id', $nfp->id)
            ->whereHas('volunteer.user', fn ($query) => $query->where('region', $region))
            ->latest('created_at')
            ->latest('id')
            ->get();

        $stats = [
            'volunteers' => $activities->pluck('volunteer_id')->unique()->count(),
            'hours' => (float) $activities->sum('hours'),
            'activities' => $activities->count(),
            'shares' => Share::query()
                ->where('shareable_type', Activity::class)
                ->whereIn('shareable_id', $activities->pluck('id'))
                ->count(),
        ];

        $amplifiers = Volunteer::query()
            ->whereIn('id', $activities->pluck('volunteer_id'))
            ->with('company')
            ->withCount(['activities as share_total' => function ($query) use ($nfp): void {
                $query->where('nfp_id', $nfp->id);
            }])
            ->get()
            ->map(function (Volunteer $volunteer) use ($activities): array {
                $activityIds = $activities->where('volunteer_id', $volunteer->id)->pluck('id');

                return [
                    'volunteer' => $volunteer,
                    'shares' => Share::query()
                        ->where('shareable_type', Activity::class)
                        ->whereIn('shareable_id', $activityIds)
                        ->count(),
                ];
            })
            ->sortByDesc('shares')
            ->values();

        return view('pages.nfp-dashboard', compact('nfp', 'activities', 'stats', 'amplifiers'));
    }

    public function companyDashboard(Request $request): View
    {
        $company = $request->user()->company()->firstOrFail();
        $region = CountryContext::activeRegion($request);
    
        $volunteers = Volunteer::query()
            ->with(['rank', 'activities.nfp'])
            ->where('company_id', $company->id)
            ->when($region !== '', fn ($query) => CountryContext::applyUsersRegionScope($query, $region))
            ->orderByDesc('total_hours')
            ->get();

        $stats = [
            'employees' => $volunteers->count(),
            'hours' => (float) $volunteers->sum('total_hours'),
            'nfps' => Activity::query()
                ->whereIn('volunteer_id', $volunteers->pluck('id'))
                ->whereNotNull('nfp_id')
                ->pluck('nfp_id')
                ->unique()
                ->count(),
            'activities' => Activity::query()->whereIn('volunteer_id', $volunteers->pluck('id'))->count(),
        ];

        return view('pages.company-dashboard', compact('company', 'volunteers', 'stats'));
    }

    public function nfpJoin(): View
    {
        $nfpPreview = Nfp::query()
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('pages.nfp-join', [
            'nfpPreview' => $nfpPreview,
            'nfpCount' => Nfp::query()->count(),
        ]);
    }

    public function companyJoin(): View
    {
        $companyPreview = Company::query()
            ->orderBy('name')
            ->limit(4)
            ->get();

        return view('pages.company-join', [
            'companyPreview' => $companyPreview,
            'companyCount' => Company::query()->count(),
        ]);
    }

    public function companyProfile(Request $request, Company $company): View
    {
        $region = CountryContext::activeRegion($request);

        if ($company->user?->region !== $region && $company->region !== $region) {
            abort(404);
        }

        $company->load(['volunteers.rank']);

        $volunteerIds = $company->volunteers->pluck('id');

        $activities = Activity::query()
            ->with(['volunteer', 'nfp'])
            ->whereIn('volunteer_id', $volunteerIds)
            ->latest('created_at')
            ->latest('id')
            ->limit(20)
            ->get();

        $causeHours = Activity::query()
            ->whereIn('volunteer_id', $volunteerIds)
            ->select('cause', DB::raw('sum(hours) as total_hours'))
            ->groupBy('cause')
            ->orderByDesc('total_hours')
            ->get();

        $isOwner = auth()->check()
            && auth()->user()->isCompany()
            && (int) auth()->user()->company?->id === (int) $company->id;

        $donations = $isOwner
            ? Donation::query()->with('nfp')->where('company_id', $company->id)->latest('donated_at')->get()
            : collect();

        $stats = [
            'employees' => $company->volunteers->count(),
            'hours' => (float) $company->volunteers->sum('total_hours'),
            'causes' => $causeHours->count(),
        ];

        return view('pages.company-profile', compact('company', 'activities', 'causeHours', 'donations', 'stats', 'isOwner'));
    }

    public function terms(): View
    {
        return view('pages.terms');
    }

    public function privacyPolicy(): View
    {
        return view('pages.privacy-policy');
    }

    public function feedback(): View
    {
        return view('pages.feedback');
    }

    public function awards(Request $request): View
    {
        $region = CountryContext::activeRegion($request);

        $activities = Activity::query()
            ->with(['volunteer.company', 'nfp'])
            ->whereHas('volunteer', fn ($query) => $query->where('community_join_status', 'accepted'))
            ->whereHas('volunteer.user', fn ($query) => $query->where('region', $region))
            ->whereNotNull('certificate')
            ->where('verified', true)
            ->latest('created_at')
            ->latest('id')
            ->get();

        $eventPhotos = EventPhoto::query()
            ->where('event_key', EventPhoto::HACKATHON_EVENT)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('pages.awards', compact('activities', 'eventPhotos'));
    }
}
