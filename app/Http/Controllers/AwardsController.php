<?php

namespace App\Http\Controllers;

use App\Models\Volunteer;
use App\Services\CommunityInvitationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AwardsController extends Controller
{
    public function invite(Request $request, Volunteer $volunteer, CommunityInvitationService $invites): View
    {
        abort_unless($request->hasValidSignature(), 403);

        $volunteer->load(['company', 'activities' => function ($query): void {
            $query->whereNotNull('certificate')->where('verified', true);
        }]);

        return view('pages.awards-invite', [
            'volunteer' => $volunteer,
            'acceptUrl' => $invites->signedAcceptUrl($volunteer),
            'declineUrl' => $invites->signedDeclineUrl($volunteer),
        ]);
    }

    public function acceptCommunity(Request $request, Volunteer $volunteer, CommunityInvitationService $invites): RedirectResponse
    {
        $this->authorizeCommunityResponse($request, $volunteer);

        if ($volunteer->isPendingCommunityJoin()) {
            $invites->recordDecision($volunteer, 'accepted');
        }

        return redirect()->route('awards')->with('status', 'Welcome to the Force4Good community!');
    }

    public function declineCommunity(Request $request, Volunteer $volunteer, CommunityInvitationService $invites): RedirectResponse
    {
        $this->authorizeCommunityResponse($request, $volunteer);

        if ($volunteer->isPendingCommunityJoin()) {
            $invites->recordDecision($volunteer, 'declined');
        }

        return redirect()->route('awards')->with('status', 'You have declined the invitation.');
    }

    private function authorizeCommunityResponse(Request $request, Volunteer $volunteer): void
    {
        if ($request->hasValidSignature()) {
            return;
        }

        $actingVolunteer = $request->user()?->volunteer;

        abort_unless($actingVolunteer !== null && $actingVolunteer->is($volunteer), 403);
    }
}
