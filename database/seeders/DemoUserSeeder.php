<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Donation;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Services\VolunteerProgressService;
use Illuminate\Database\Seeder;

class DemoUserSeeder extends Seeder
{
    public function run(): void
    {
        $rankId = Rank::query()->where('level', 1)->value('id');
        $progress = app(VolunteerProgressService::class);

        $unilever = Company::query()->updateOrCreate(
            ['name' => 'Unilever'],
            [
                'industry' => 'Consumer Goods',
                'employee_count' => 5000,
                'region' => 'india',
                'description' => 'Global consumer goods company supporting employee volunteering.',
            ]
        );

        $tcs = Company::query()->updateOrCreate(
            ['name' => 'TCS'],
            [
                'industry' => 'Technology & IT',
                'employee_count' => 600000,
                'region' => 'india',
            ]
        );

        $companyUser = User::query()->updateOrCreate(
            ['email' => 'company@force4good.test'],
            [
                'name' => 'Alex Taylor',
                'password' => 'password',
                'role' => User::ROLE_COMPANY,
                'region' => 'india',
            ]
        );

        $unilever->update(['user_id' => $companyUser->id]);

        $nfpUser = User::query()->updateOrCreate(
            ['email' => 'nfp@force4good.test'],
            [
                'name' => 'Anjali Sharma',
                'password' => 'password',
                'role' => User::ROLE_NFP,
                'region' => 'india',
            ]
        );

        $teachForIndia = Nfp::query()->updateOrCreate(
            ['name' => 'Teach For India'],
            [
                'user_id' => $nfpUser->id,
                'cause' => '📚 Education',
                'description' => 'We work with under-resourced schools so every child gets an excellent education.',
                'region' => 'india',
            ]
        );

        $awaaz = Nfp::query()->updateOrCreate(
            ['name' => 'Awaaz Foundation'],
            [
                'cause' => '🌱 Environment',
                'description' => 'Environmental advocacy and community action.',
                'region' => 'india',
            ]
        );

        $sneha = Nfp::query()->updateOrCreate(
            ['name' => 'SNEHA'],
            [
                'cause' => '❤️ Health',
                'description' => 'Society for Nutrition, Education and Health Action.',
                'region' => 'india',
            ]
        );

        $demoVolunteers = [
            [
                'email' => 'volunteer@force4good.test',
                'name' => 'Priya Mehta',
                'job_title' => 'Head of Sustainability',
                'company' => $unilever,
                'bio' => 'I volunteer to put empathy at the centre of my work.',
            ],
            [
                'email' => 'sarah@force4good.test',
                'name' => 'Sarah Chen',
                'job_title' => 'Head of Sustainability',
                'company' => $unilever,
                'bio' => 'I volunteer because business leaders can create real change in communities that need it most.',
            ],
            [
                'email' => 'rajiv@force4good.test',
                'name' => 'Rajiv Gupta',
                'job_title' => 'Engineering Manager',
                'company' => $tcs,
                'bio' => 'Giving time to education is how I pay it forward.',
            ],
        ];

        $volunteers = [];

        foreach ($demoVolunteers as $demo) {
            $user = User::query()->updateOrCreate(
                ['email' => $demo['email']],
                [
                    'name' => $demo['name'],
                    'password' => 'password',
                    'role' => User::ROLE_VOLUNTEER,
                    'region' => 'india',
                ]
            );

            $volunteers[] = Volunteer::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $demo['name'],
                    'job_title' => $demo['job_title'],
                    'company_id' => $demo['company']->id,
                    'bio' => $demo['bio'],
                    'rank_id' => $rankId,
                    'linkedin' => null,
                ]
            );
        }

        [$priya, $sarah, $rajiv] = $volunteers;

        $activitySeed = [
            [$sarah, $awaaz, '🌱 Environment', 6, 'Beach cleanup with Awaaz Foundation — plastic-free shores start with us.'],
            [$sarah, $teachForIndia, '📚 Education', 8, 'Mentored students on career storytelling and interview skills.'],
            [$sarah, $sneha, '❤️ Health', 4, 'Supported a community health awareness drive with SNEHA.'],
            [$rajiv, $teachForIndia, '📚 Education', 10, 'Ran a weekend coding workshop for Teach For India fellows.'],
            [$rajiv, $teachForIndia, '📚 Education', 8, 'Helped design classroom activity kits for under-resourced schools.'],
            [$priya, $sneha, '❤️ Health', 5, 'Volunteered at a maternal health outreach event.'],
            [$priya, $awaaz, '🌱 Environment', 3, 'Tree plantation drive with colleagues.'],
        ];

        foreach ($activitySeed as [$volunteer, $nfp, $cause, $hours, $description]) {
            Activity::query()->updateOrCreate(
                [
                    'volunteer_id' => $volunteer->id,
                    'nfp_id' => $nfp->id,
                    'description' => $description,
                ],
                [
                    'cause' => $cause,
                    'hours' => $hours,
                    'activity_date' => now()->subDays(random_int(1, 60))->toDateString(),
                    'verified' => true,
                ]
            );
        }

        $sarahActivity = Activity::query()->where('volunteer_id', $sarah->id)->first();
        if ($sarahActivity) {
            $sarahActivity->taggedVolunteers()->syncWithoutDetaching([$rajiv->id, $priya->id]);
        }

        Donation::query()->updateOrCreate(
            [
                'volunteer_id' => $sarah->id,
                'nfp_id' => $teachForIndia->id,
                'amount' => 2500,
            ],
            ['donated_at' => now()->subDays(10)->toDateString()]
        );

        Donation::query()->updateOrCreate(
            [
                'company_id' => $unilever->id,
                'nfp_id' => $teachForIndia->id,
                'amount' => 50000,
            ],
            ['donated_at' => now()->subDays(20)->toDateString()]
        );

        foreach ($volunteers as $volunteer) {
            $progress->sync($volunteer->fresh());
        }
    }
}
