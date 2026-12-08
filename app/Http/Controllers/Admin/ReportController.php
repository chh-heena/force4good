<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ReportController extends Controller
{
    public function hoursByCause(): View
    {
        $rows = DB::table('activities')
            ->select('cause', DB::raw('COUNT(DISTINCT volunteer_id) as unique_volunteers'), DB::raw('COUNT(*) as activity_count'), DB::raw('ROUND(SUM(hours), 1) as total_hours'), DB::raw('ROUND(AVG(hours), 1) as avg_hours_per_activity'))
            ->where('hours', '>', 0)->groupBy('cause')->orderByDesc('total_hours')->paginate(10)->withQueryString();

        return view('admin.reports.hours-cause', [
            'rows' => $rows,
            'totalRows' => $rows->total(),
            'hasRows' => $rows->isNotEmpty(),
            'firstRow' => $rows->firstItem(),
            'maxHours' => max((float) $rows->getCollection()->max('total_hours'), 1),
        ]);
    }

    public function hoursByNfp(): View
    {
        $rows = DB::table('activities')->leftJoin('nfps', 'nfps.id', '=', 'activities.nfp_id')
            ->selectRaw("COALESCE(nfps.name, 'Unspecified') as nfp_name, COALESCE(activities.cause, 'Unspecified') as cause, COUNT(DISTINCT activities.volunteer_id) as unique_volunteers, COUNT(*) as activity_count, ROUND(SUM(activities.hours), 1) as total_hours, SUM(CASE WHEN activities.verified = 1 THEN 1 ELSE 0 END) as verified_activities")
            ->groupBy('nfps.name', 'activities.cause')->orderByDesc('total_hours')->paginate(10)->withQueryString();

        return view('admin.reports.hours-nfp', [
            'rows' => $rows,
            'totalRows' => $rows->total(),
            'hasRows' => $rows->isNotEmpty(),
            'firstRow' => $rows->firstItem(),
        ]);
    }

    public function hoursByCompany(): View
    {
        $rows = DB::table('activities')->join('volunteers', 'volunteers.id', '=', 'activities.volunteer_id')->leftJoin('companies', 'companies.id', '=', 'volunteers.company_id')
            ->selectRaw("COALESCE(companies.name, 'Independent') as company, COUNT(DISTINCT activities.volunteer_id) as volunteers, COUNT(*) as activity_count, ROUND(SUM(activities.hours), 1) as total_hours, ROUND(SUM(activities.hours) / NULLIF(COUNT(DISTINCT activities.volunteer_id), 0), 1) as avg_hours_per_volunteer")
            ->groupBy('companies.name')->orderByDesc('total_hours')->paginate(10)->withQueryString();

        return view('admin.reports.hours-company', [
            'rows' => $rows,
            'totalRows' => $rows->total(),
            'hasRows' => $rows->isNotEmpty(),
            'firstRow' => $rows->firstItem(),
        ]);
    }

    public function donationsByCause(): View
    {
        $rows = $this->donationByCauseRows('volunteer_id');
        $companyRows = $this->donationByCauseRows('company_id');

        return view('admin.reports.donations-cause', compact('rows', 'companyRows'));
    }

    public function donationsByNfp(): View
    {
        $rows = $this->donationByNfpRows('volunteer_id');
        $companyRows = $this->donationByNfpRows('company_id');

        return view('admin.reports.donations-nfp', compact('rows', 'companyRows'));
    }

    private function donationByCauseRows(string $donorColumn): array
    {
        return DB::table('donations')->leftJoin('nfps', 'nfps.id', '=', 'donations.nfp_id')
            ->whereNotNull("donations.{$donorColumn}")
            ->selectRaw("COALESCE(nfps.cause, 'Unspecified') as cause, COUNT(DISTINCT donations.{$donorColumn}) as unique_donors, COUNT(*) as donation_count, ROUND(SUM(donations.amount), 2) as total_donated, ROUND(AVG(donations.amount), 2) as avg_donation")
            ->groupBy('nfps.cause')->orderByDesc('total_donated')->get()->map(fn ($row): array => (array) $row)->all();
    }

    private function donationByNfpRows(string $donorColumn): array
    {
        return DB::table('donations')->leftJoin('nfps', 'nfps.id', '=', 'donations.nfp_id')
            ->whereNotNull("donations.{$donorColumn}")
            ->selectRaw("COALESCE(nfps.name, 'Unspecified') as nfp_name, COALESCE(nfps.cause, 'Unspecified') as cause, COUNT(DISTINCT donations.{$donorColumn}) as unique_donors, COUNT(*) as donation_count, ROUND(SUM(donations.amount), 2) as total_donated")
            ->groupBy('nfps.name', 'nfps.cause')->orderByDesc('total_donated')->get()->map(fn ($row): array => (array) $row)->all();
    }
}
