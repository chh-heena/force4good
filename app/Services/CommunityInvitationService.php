<?php

namespace App\Services;

use App\Mail\CommunityInviteMail;
use App\Mail\CommunityJoinDecisionMail;
use App\Models\Volunteer;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\URL;

class CommunityInvitationService
{
    public function signedInviteUrl(Volunteer $volunteer): string
    {
        return URL::signedRoute('awards.invite', ['volunteer' => $volunteer]);
    }

    public function signedAcceptUrl(Volunteer $volunteer): string
    {
        return URL::signedRoute('awards.accept', ['volunteer' => $volunteer]);
    }

    public function signedDeclineUrl(Volunteer $volunteer): string
    {
        return URL::signedRoute('awards.decline', ['volunteer' => $volunteer]);
    }

    public function invite(Volunteer $volunteer): void
    {
        $user = $volunteer->user;

        if ($user === null || $user->email === '') {
            return;
        }

        Mail::to($user->email, $user->name)->send(new CommunityInviteMail(
            volunteer: $volunteer,
            inviteUrl: $this->signedInviteUrl($volunteer),
            acceptUrl: $this->signedAcceptUrl($volunteer),
            declineUrl: $this->signedDeclineUrl($volunteer),
        ));
    }

    public function invitePendingCertificateHolders(): int
    {
        $volunteers = Volunteer::query()
            ->where('community_join_status', 'pending')
            ->whereHas('user', fn ($query) => $query->whereNotNull('email'))
            ->whereHas('activities', function ($query): void {
                $query->whereNotNull('certificate')->where('verified', true);
            })
            ->with('user')
            ->get();

        foreach ($volunteers as $volunteer) {
            $this->invite($volunteer);
        }

        return $volunteers->count();
    }

    // public function recordDecision(Volunteer $volunteer, string $status): void
    // {
    //     $volunteer->update(['community_join_status' => $status]);

    //     $user = $volunteer->fresh()?->user;

    //     if ($user === null || $user->email === '') {
    //         return;
    //     }

    //     Mail::to($user->email, $user->name)->send(new CommunityJoinDecisionMail(
    //         volunteer: $volunteer->fresh(),
    //         status: $status,
    //     ));
    // }


    public function recordDecision(Volunteer $volunteer, string $status): void{
        $freshVolunteer = $volunteer->fresh();

        if ($freshVolunteer === null) {
            return;
        }

        $updateData = [
            'community_join_status' => $status,
        ];

        if ($status === 'accepted') {
            $updateData['status'] = Volunteer::STATUS_ACTIVE;
        }

        $freshVolunteer->update($updateData);
        $freshVolunteer->refresh();

        $user = $freshVolunteer->user;

        if ($user === null || $user->email === '') {
            return;
        }

        Mail::to($user->email, $user->name)->send(
            new CommunityJoinDecisionMail(
                volunteer: $freshVolunteer,
                status: $status,
            )
        );
    }

}
