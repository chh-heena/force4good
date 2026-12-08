<?php

namespace App\Http\Controllers;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\RewardsEnquiry;
use App\Models\Volunteer;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function adminDashboard(Request $request): View
    {
        return view('admin.pages.dashboard', [
            'stats' => [
                'volunteers' => Volunteer::query()->count(),
                'companies' => Company::query()->count(),
                'nfps' => Nfp::query()->count(),
                'hours' => Activity::query()->sum('hours'),
                'activities' => Activity::query()->count(),
                'newEnquiries' => RewardsEnquiry::query()->where('status', 'new')->count(),
            ],
            'recentEnquiries' => RewardsEnquiry::query()->latest()->limit(5)->get(),
            'admin' => $request->user(),
        ]);
    }
}
