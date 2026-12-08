<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use App\Services\CommunityInvitationService;
use App\Services\Force4GoodCertificateGenerator;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rules\File;
use Illuminate\View\View;

class CertificateController extends Controller
{
    public function index(Request $request): View
    {
        $search = $request->string('search')->trim()->toString();
        $activities = Activity::query()
            ->with(['volunteer.user', 'volunteer.company', 'nfp'])
            ->where(function ($query): void {
                $query->whereNotNull('certificate')->orWhere('verified', true);
            })
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($query) use ($search): void {
                    $query->where('description', 'like', "%{$search}%")
                        ->orWhere('cause', 'like', "%{$search}%")
                        ->orWhereHas('volunteer', function ($volunteerQuery) use ($search): void {
                            $volunteerQuery->where('name', 'like', "%{$search}%")
                                ->orWhere('job_title', 'like', "%{$search}%")
                                ->orWhereHas('user', fn ($userQuery) => $userQuery->where('email', 'like', "%{$search}%"))
                                ->orWhereHas('company', fn ($companyQuery) => $companyQuery->where('name', 'like', "%{$search}%"));
                        })
                        ->orWhereHas('nfp', fn ($nfpQuery) => $nfpQuery->where('name', 'like', "%{$search}%"));
                });
            })
            ->latest('id')
            ->paginate(20)
            ->withQueryString();

        return view('admin.certificates.index', compact('activities', 'search'));
    }

    public function update(Request $request, Activity $activity): RedirectResponse
    {
        $request->validate([
            'certificate' => ['required', File::types(['jpg', 'jpeg', 'png', 'webp', 'pdf', 'svg'])->max(10 * 1024)],
        ]);

        $previous = $activity->certificate;
        $path = $request->file('certificate')->store('certificates', 'public');
        $activity->update(['certificate' => $path, 'verified' => true]);

        if ($previous && ! str_starts_with($previous, 'http://') && ! str_starts_with($previous, 'https://') && $previous !== $path) {
            Storage::disk('public')->delete($previous);
        }

        return redirect()
            ->route('admin.certificates.index', request()->only('search'))
            ->with('status', 'Certificate uploaded.');
    }

    public function generate(Activity $activity, Force4GoodCertificateGenerator $generator): RedirectResponse
    {
        $path = $generator->storeFor($activity);
        $activity->update(['certificate' => $path, 'verified' => true]);

        return redirect()
            ->route('admin.certificates.index', request()->only('search'))
            ->with('status', 'Force4Good certificate generated.');
    }

    public function sendInvite(Activity $activity, CommunityInvitationService $invites): RedirectResponse
    {
        $volunteer = $activity->volunteer;

        abort_unless($volunteer !== null, 404);

        if ($volunteer->user?->email === null || $volunteer->user->email === '') {
            return redirect()
                ->route('admin.certificates.index', request()->only('search'))
                ->with('status', 'This volunteer has no email address.');
        }

        $invites->invite($volunteer);

        return redirect()
            ->route('admin.certificates.index', request()->only('search'))
            ->with('status', 'Invitation email sent to '.$volunteer->user->email.'.');
    }

    public function sendInvites(CommunityInvitationService $invites): RedirectResponse
    {
        $sent = $invites->invitePendingCertificateHolders();

        return redirect()
            ->route('admin.certificates.index', request()->only('search'))
            ->with('status', $sent.' community invitation emails sent.');
    }
}
