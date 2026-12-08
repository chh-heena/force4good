<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Company;
use App\Models\ContactEnquiry;
use App\Models\Donation;
use App\Models\Inspiration;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\RewardsEnquiry;
use App\Models\Share;
use App\Models\User;
use App\Models\Volunteer;
use App\Services\VolunteerProgressService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class DemoDataSeeder extends Seeder
{
    public function run(): void
    {
        $progress = app(VolunteerProgressService::class);
        $rankId = Rank::query()->where('level', 1)->value('id');

        $causes = [
            '📚 Education',
            '❤️ Health',
            '🌱 Environment',
            '🏠 Poverty Alleviation',
            '👶 Children',
            '🐾 Animal Welfare',
            '🧡 Social Services',
            '🤝 Human Rights',
        ];

        $companyDefs = [
            ['Unilever', 'Consumer Goods', 5000],
            ['TCS', 'Technology & IT', 600000],
            ['HSBC India', 'Banking & Financial Services', 40000],
            ['Infosys', 'Technology & IT', 320000],
            ['Wipro', 'Technology & IT', 250000],
            ['Accenture', 'Consulting & Professional Services', 180000],
            ['Deloitte India', 'Consulting & Professional Services', 90000],
            ['Mahindra Group', 'Manufacturing', 260000],
            ['ICICI Bank', 'Banking & Financial Services', 130000],
            ['Axis Bank', 'Banking & Financial Services', 90000],
            ['Reliance Industries', 'Energy', 350000],
            ['HCLTech', 'Technology & IT', 220000],
            ['Tech Mahindra', 'Technology & IT', 150000],
            ['Capgemini', 'Consulting & Professional Services', 120000],
            ['Cognizant', 'Technology & IT', 350000],
            ['Hindustan Unilever', 'Consumer Goods', 21000],
            ['Tata Steel', 'Manufacturing', 75000],
            ['Godrej', 'Consumer Goods', 28000],
        ];

        $companies = collect($companyDefs)->map(function (array $def) {
            return Company::query()->updateOrCreate(
                ['name' => $def[0]],
                [
                    'industry' => $def[1],
                    'employee_count' => $def[2],
                    'region' => 'india',
                    'description' => $def[0].' supports employee volunteering through Force4Good.',
                ]
            );
        });

        $nfpDefs = [
            ['Teach For India', '📚 Education'],
            ['Awaaz Foundation', '🌱 Environment'],
            ['SNEHA', '❤️ Health'],
            ['Pratham', '📚 Education'],
            ['CRY (Child Rights and You)', '👶 Children'],
            ['Goonj', '🏠 Poverty Alleviation'],
            ['Rang De', '🏠 Poverty Alleviation'],
            ['Clean Seas India', '🌱 Environment'],
            ['Doctors For You', '❤️ Health'],
            ['Akshaya Patra', '👶 Children'],
            ['Wildlife SOS', '🐾 Animal Welfare'],
            ['HelpAge India', '🧡 Social Services'],
            ['Magic Bus', '📚 Education'],
            ['Smile Foundation', '👶 Children'],
            ['GiveIndia Network Partner', '🧡 Social Services'],
            ['Youth for Seva', '🤝 Human Rights'],
            ['iVolunteer Partner Org', '🧡 Social Services'],
            ['Seva Mandir', '🏠 Poverty Alleviation'],
        ];

        $nfps = collect($nfpDefs)->map(function (array $def) {
            return Nfp::query()->updateOrCreate(
                ['name' => $def[0]],
                [
                    'cause' => $def[1],
                    'description' => $def[0].' works on '.$def[1].' with community partners across India.',
                    'region' => 'india',
                ]
            );
        });

        $companyUser = User::query()->updateOrCreate(
            ['email' => 'company@force4good.test'],
            [
                'name' => 'Alex Taylor',
                'password' => 'password',
                'role' => User::ROLE_COMPANY,
                'region' => 'india',
            ]
        );
        $companies[0]->update(['user_id' => $companyUser->id]);

        $nfpUser = User::query()->updateOrCreate(
            ['email' => 'nfp@force4good.test'],
            [
                'name' => 'Anjali Sharma',
                'password' => 'password',
                'role' => User::ROLE_NFP,
                'region' => 'india',
            ]
        );
        $nfps[0]->update(['user_id' => $nfpUser->id]);

        for ($i = 1; $i <= 5; $i++) {
            $cUser = User::query()->updateOrCreate(
                ['email' => "company{$i}@force4good.test"],
                [
                    'name' => 'Company Admin '.$i,
                    'password' => 'password',
                    'role' => User::ROLE_COMPANY,
                    'region' => 'india',
                ]
            );
            $companies[$i]->update(['user_id' => $cUser->id]);
        }

        for ($i = 1; $i <= 5; $i++) {
            $nUser = User::query()->updateOrCreate(
                ['email' => "nfp{$i}@force4good.test"],
                [
                    'name' => 'NFP Contact '.$i,
                    'password' => 'password',
                    'role' => User::ROLE_NFP,
                    'region' => 'india',
                ]
            );
            $nfps[$i]->update(['user_id' => $nUser->id]);
        }

        $volunteerDefs = [
            ['volunteer@force4good.test', 'Priya Mehta', 'Head of Sustainability', 0],
            ['sarah@force4good.test', 'Sarah Chen', 'Sustainability Lead', 0],
            ['rajiv@force4good.test', 'Rajiv Gupta', 'Engineering Manager', 1],
            ['maya@force4good.test', 'Maya Rao', 'Marketing Director', 0],
            ['james@force4good.test', 'James Thompson', 'Supply Chain VP', 0],
            ['pooja@force4good.test', 'Pooja Nair', 'Head of HR Strategy', 1],
            ['vikram@force4good.test', 'Vikram Kapoor', 'Product Lead', 2],
            ['deepa@force4good.test', 'Deepa Varma', 'Finance Controller', 3],
            ['amit@force4good.test', 'Amit Kumar', 'Sales Director', 4],
            ['neha@force4good.test', 'Neha Joshi', 'People Partner', 5],
            ['arjun@force4good.test', 'Arjun Patel', 'UX Lead', 6],
            ['kavya@force4good.test', 'Kavya Iyer', 'Operations Manager', 7],
            ['rohan@force4good.test', 'Rohan Desai', 'Strategy Analyst', 8],
            ['isha@force4good.test', 'Isha Malhotra', 'Brand Manager', 9],
            ['kabir@force4good.test', 'Kabir Singh', 'Engineering Director', 10],
            ['ananya@force4good.test', 'Ananya Reddy', 'CSR Lead', 11],
            ['dev@force4good.test', 'Dev Sharma', 'Data Scientist', 12],
            ['meera@force4good.test', 'Meera Nair', 'Legal Counsel', 13],
            ['samir@force4good.test', 'Samir Khan', 'Customer Success', 14],
            ['tara@force4good.test', 'Tara Banerjee', 'Learning & Development', 15],
        ];

        $volunteers = collect($volunteerDefs)->map(function (array $def) use ($companies, $rankId) {
            $user = User::query()->updateOrCreate(
                ['email' => $def[0]],
                [
                    'name' => $def[1],
                    'password' => 'password',
                    'role' => User::ROLE_VOLUNTEER,
                    'region' => 'india',
                ]
            );

            return Volunteer::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $def[1],
                    'job_title' => $def[2],
                    'company_id' => $companies[$def[3]]->id,
                    'bio' => 'I volunteer to create measurable community impact through '.$def[2].'.',
                    'rank_id' => $rankId,
                    'linkedin' => 'https://linkedin.com/in/'.Str::slug($def[1]),
                ]
            );
        });

        $activityTemplates = [
            'Mentored students on career storytelling and interview skills.',
            'Beach cleanup collecting plastic waste with colleagues.',
            'Supported a community health awareness drive.',
            'Ran a weekend coding workshop for under-resourced schools.',
            'Helped pack relief kits for flood-affected families.',
            'Tree plantation drive with corporate volunteers.',
            'Facilitated a financial literacy session for first-time entrepreneurs.',
            'Volunteered at a maternal health outreach event.',
            'Organised a book donation and reading circle.',
            'Supported an animal rescue and shelter day.',
        ];

        foreach ($volunteers as $index => $volunteer) {
            $activityCount = 2 + ($index % 3);

            for ($a = 0; $a < $activityCount; $a++) {
                $nfp = $nfps[($index + $a) % $nfps->count()];
                $cause = $nfp->cause ?: $causes[($index + $a) % count($causes)];
                $description = $activityTemplates[($index + $a) % count($activityTemplates)].' ('.$nfp->name.')';

                Activity::query()->updateOrCreate(
                    [
                        'volunteer_id' => $volunteer->id,
                        'nfp_id' => $nfp->id,
                        'description' => $description,
                    ],
                    [
                        'cause' => $cause,
                        'hours' => 2 + (($index + $a) % 8),
                        'activity_date' => now()->subDays(1 + (($index * 3 + $a * 5) % 90))->toDateString(),
                        'verified' => ($index + $a) % 4 !== 0,
                    ]
                );
            }
        }

        $first = $volunteers[1] ?? $volunteers->first();
        $second = $volunteers[2] ?? $volunteers->skip(1)->first();
        $third = $volunteers[0] ?? $volunteers->first();

        $tagActivity = Activity::query()->where('volunteer_id', $first->id)->first();
        if ($tagActivity && $second && $third) {
            $tagActivity->taggedVolunteers()->syncWithoutDetaching([$second->id, $third->id]);
        }

        foreach ($volunteers->take(18) as $index => $volunteer) {
            $nfp = $nfps[$index % $nfps->count()];

            Donation::query()->updateOrCreate(
                [
                    'volunteer_id' => $volunteer->id,
                    'nfp_id' => $nfp->id,
                    'amount' => 500 + ($index * 250),
                ],
                ['donated_at' => now()->subDays(5 + $index)->toDateString()]
            );
        }

        foreach ($companies->take(15) as $index => $company) {
            $nfp = $nfps[$index % $nfps->count()];

            Donation::query()->updateOrCreate(
                [
                    'company_id' => $company->id,
                    'nfp_id' => $nfp->id,
                    'amount' => 10000 + ($index * 5000),
                ],
                ['donated_at' => now()->subDays(10 + $index)->toDateString()]
            );
        }

        $platforms = ['linkedin', 'instagram', 'facebook', 'x', 'whatsapp'];
        foreach ($volunteers->take(16) as $index => $volunteer) {
            $activity = Activity::query()->where('volunteer_id', $volunteer->id)->first();
            if (! $activity || ! $volunteer->user_id) {
                continue;
            }

            Share::query()->updateOrCreate(
                [
                    'user_id' => $volunteer->user_id,
                    'platform' => $platforms[$index % count($platforms)],
                    'shareable_type' => Activity::class,
                    'shareable_id' => $activity->id,
                ],
                []
            );
        }

        $allActivities = Activity::query()->latest('id')->limit(20)->get();
        foreach ($volunteers->take(18) as $index => $volunteer) {
            if (! $volunteer->user_id) {
                continue;
            }

            $activity = $allActivities[$index % $allActivities->count()];

            Inspiration::query()->updateOrCreate(
                [
                    'user_id' => $volunteer->user_id,
                    'activity_id' => $activity->id,
                ],
                []
            );
        }

        for ($i = 1; $i <= 16; $i++) {
            RewardsEnquiry::query()->updateOrCreate(
                ['email' => "rewards{$i}@example.com"],
                [
                    'name' => 'Rewards Contact '.$i,
                    'job_title' => 'CSR Lead',
                    'company' => $companies[($i - 1) % $companies->count()]->name,
                    'phone' => '+91 98'.str_pad((string) (70000000 + $i), 8, '0', STR_PAD_LEFT),
                    'status' => $i % 3 === 0 ? 'contacted' : 'new',
                ]
            );

            ContactEnquiry::query()->updateOrCreate(
                ['email' => "contact{$i}@example.com"],
                [
                    'name' => 'Contact Person '.$i,
                    'message' => 'We want to bring Force4Good to our organisation. Enquiry #'.$i,
                    'type' => 'about',
                ]
            );
        }

        foreach ($volunteers as $volunteer) {
            $progress->sync($volunteer->fresh());
        }
    }
}
