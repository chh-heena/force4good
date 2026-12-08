<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Rank;
use App\Models\User;
use App\Models\Volunteer;
use App\Services\Force4GoodCertificateGenerator;
use App\Services\VolunteerProgressService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class HackathonAttendeeVolunteerSeeder extends Seeder
{
    public function run(VolunteerProgressService $progress, Force4GoodCertificateGenerator $certificates): void
    {
        $rankId = Rank::query()->where('level', 1)->value('id');

        $hansFoundationUser = User::query()->updateOrCreate(
            ['email' => 'hans.foundation@force4good.biz'],
            [
                'name' => 'The Hans Foundation Admin',
                'password' => 'password',
                'role' => User::ROLE_NFP,
                'region' => 'india',
            ],
        );

        $hansFoundation = Nfp::query()->updateOrCreate(
            ['name' => 'The Hans Foundation'],
            [
                'user_id' => $hansFoundationUser->id,
                'website' => 'https://thehansfoundation.org',
                'cause' => 'Health, Education, Disability Inclusion',
                'description' => 'The Hans Foundation is a philanthropic organization supporting healthcare, education, and disability inclusion initiatives across India.',
                'region' => 'india',
            ],
        );

        foreach ($this->attendees() as $attendee) {
            $companyEmail = Str::slug($attendee['company']).'@force4good.biz';
            $companyUser = User::query()->updateOrCreate(
                ['email' => $companyEmail],
                [
                    'name' => $attendee['company'].' Admin',
                    'password' => 'password',
                    'role' => User::ROLE_COMPANY,
                    'region' => 'india',
                ],
            );

            $company = Company::query()->updateOrCreate(
                ['name' => $attendee['company']],
                [
                    'user_id' => $companyUser->id,
                    'industry' => 'Corporate',
                    'region' => 'india',
                    'description' => $attendee['company'].' participated in The Hans Foundation Hackathon through Force4Good.',
                ],
            );

            $name = trim($attendee['first_name'].' '.$attendee['last_name']);
            $email = Str::lower(trim($attendee['email']));

            $user = User::query()->updateOrCreate(
                ['email' => $email],
                [
                    'name' => $name,
                    'password' => 'password',
                    'role' => User::ROLE_VOLUNTEER,
                    'region' => 'india',
                ],
            );

            $volunteer = Volunteer::query()->updateOrCreate(
                ['user_id' => $user->id],
                [
                    'name' => $name,
                    'job_title' => trim($attendee['job_title']),
                    'company_id' => $company->id,
                    'bio' => $this->bioFor($attendee),
                    'rank_id' => $rankId,
                    'photo' => $this->dummyPhotoFor($attendee),
                    'status' => Volunteer::STATUS_PENDING,
                ],
            );

            $activity = Activity::query()
                ->where('volunteer_id', $volunteer->id)
                ->where('nfp_id', $hansFoundation->id)
                ->whereDate('activity_date', '2026-09-08')
                ->where('description', 'like', '%Hans Foundation Hackathon%')
                ->first();

            if ($activity === null) {
                $activity = Activity::query()->create([
                    'volunteer_id' => $volunteer->id,
                    'nfp_id' => $hansFoundation->id,
                    'cause' => $this->causeFor($attendee['challenge']),
                    'hours' => 16,
                    'activity_date' => '2026-09-08',
                    'description' => $this->activityDescriptionFor($attendee),
                    'verified' => true,
                ]);
            } else {
                $activity->update([
                    'cause' => $this->causeFor($attendee['challenge']),
                    'hours' => 16,
                    'description' => $this->activityDescriptionFor($attendee),
                    'verified' => true,
                ]);
            }

            $activity->update(['certificate' => $certificates->storeFor($activity)]);

            Activity::query()
                ->where('volunteer_id', $volunteer->id)
                ->whereKeyNot($activity->id)
                ->where('description', 'like', '%Hans Foundation Hackathon%')
                ->delete();

            $progress->sync($volunteer);
        }
    }

    /**
     * @param  array{challenge: string, team: string}  $attendee
     */
    private function bioFor(array $attendee): string
    {
        $parts = ['Force4Good Hackathon attendee.'];

        if ($attendee['challenge'] !== '') {
            $parts[] = 'Challenge: '.$attendee['challenge'].'.';
        }

        if ($attendee['team'] !== '') {
            $parts[] = 'Team: '.$attendee['team'].'.';
        }

        return implode(' ', $parts);
    }

    /**
     * @param  array{challenge: string}  $attendee
     */
    private function activityDescriptionFor(array $attendee): string
    {
        $hours = ' Recognised for 8 hours plus 8 bonus hours.';

        if ($attendee['challenge'] === '') {
            return 'Participated in The Hans Foundation Hackathon through Force4Good.'.$hours;
        }

        return 'Participated in The Hans Foundation Hackathon through Force4Good: '.$attendee['challenge'].'.'.$hours;
    }

    private function causeFor(string $challenge): string
    {
        return match (true) {
            str_contains($challenge, 'Health') => 'Health',
            str_contains($challenge, 'Education') => 'Education',
            str_contains($challenge, 'Disability') => 'Disability Inclusion',
            default => 'Health',
        };
    }

    private function dummyPhotoFor(array $attendee): string
    {
        $hash = md5($attendee['email']);

        return "https://api.dicebear.com/7.x/avataaars/svg?seed={$hash}";
    }

    /**
     * @return array<int, array{company: string, team: string, first_name: string, last_name: string, job_title: string, email: string, challenge: string}>
     */
    private function attendees(): array
    {
        return [
            ['company' => 'EY Global Delivery Service', 'team' => '', 'first_name' => 'Deepak', 'last_name' => 'Arora', 'job_title' => 'Associate Director', 'email' => 'deepak.arora3@gds.ey.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'EY Global Delivery Service', 'team' => '', 'first_name' => 'Apurva', 'last_name' => 'Kodgule', 'job_title' => 'Assistant Director', 'email' => 'apurv.kodgule@gds.ey.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'EY Global Delivery Service', 'team' => '', 'first_name' => 'Anshul', 'last_name' => 'Agarwal', 'job_title' => 'Supervision Assoiciate', 'email' => 'anshul.agarwal2@gds.ey.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Life Insurance Company Limited', 'team' => '', 'first_name' => 'Priyanka', 'last_name' => 'Deshpande', 'job_title' => 'DVP', 'email' => 'deshpande.priyanka@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Akshay', 'last_name' => 'Sadalge', 'job_title' => 'DVP', 'email' => 'akshay.sadalge@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Harwinder', 'last_name' => 'Singh Arora', 'job_title' => 'AVP', 'email' => 'harwinder.arora@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Herin', 'last_name' => 'Shah', 'job_title' => 'AVP', 'email' => 'herin.shah@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Shubham', 'last_name' => 'Mehta', 'job_title' => 'DVP', 'email' => 'shubham.mehta@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Rytham', 'last_name' => 'Bhutani', 'job_title' => 'DVP', 'email' => 'rytham.bhutani@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Ishan', 'last_name' => 'Agrawal', 'job_title' => 'DVP', 'email' => 'ishan.agrawal@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Raja', 'last_name' => 'Naresh Choppa', 'job_title' => 'DVP', 'email' => 'choppa.rajanaresh@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Gaurav', 'last_name' => 'Kamat', 'job_title' => 'DVP', 'email' => 'gaurav.kamat@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Sharda', 'last_name' => 'Sharma', 'job_title' => 'AVP', 'email' => 'sharda.sharma@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Aditi', 'last_name' => 'Garg', 'job_title' => 'Senior Manager', 'email' => 'aditi.garg@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Mahindra Prime Limited', 'team' => '', 'first_name' => 'Ashima', 'last_name' => 'Suri', 'job_title' => 'AVP', 'email' => 'ashima.suri@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Kotak Securities Limited', 'team' => '', 'first_name' => 'Gauravkumar', 'last_name' => 'Shukla', 'job_title' => 'AVP', 'email' => 'gauravkumar.shukla@kotak.com', 'challenge' => 'Challenge 1: Health - Follow-up Care in MMUs'],
            ['company' => 'Capgemini', 'team' => '', 'first_name' => 'Durga', 'last_name' => 'Tendolkar', 'job_title' => 'Consultant / BA', 'email' => 'durga.tendolkar@capgemini.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Capgemini', 'team' => '', 'first_name' => 'Ishwar', 'last_name' => 'Singh', 'job_title' => 'Software Engineer', 'email' => 'ishwar.b.singh@capgemini.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Capgemini', 'team' => '', 'first_name' => 'Rutuja Sunil', 'last_name' => 'Bhoite', 'job_title' => 'Asst. Consultant', 'email' => 'rutuja-sunil.bhoite@capgemini.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Capgemini', 'team' => '', 'first_name' => 'Tasmiya', 'last_name' => 'Sarfaraz Khan', 'job_title' => 'Software Engineer', 'email' => 'tasmiya.sarfaraz-khan@capgemini.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Capgemini', 'team' => '', 'first_name' => 'Indudhar', 'last_name' => 'G J', 'job_title' => 'Sr. Software Engineer', 'email' => 'indudhar.g-j@capgemini.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Capgemini', 'team' => '', 'first_name' => 'Ojas', 'last_name' => 'Ojas', 'job_title' => 'Software Engineer', 'email' => 'ojas.ojas@capgemini.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Abheejeet', 'last_name' => 'Saini', 'job_title' => 'DVP', 'email' => 'abheejeet.saini@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Harsh', 'last_name' => 'Doshi', 'job_title' => 'AVP', 'email' => 'harsh.doshi1@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Suvojit', 'last_name' => 'Mitra', 'job_title' => 'DVP', 'email' => 'suvojit.mitra@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Pushkar', 'last_name' => 'Sathe', 'job_title' => 'DVP', 'email' => 'pushkar.sathe@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Prachi', 'last_name' => 'Bhayani', 'job_title' => 'VP', 'email' => 'prachi.modi@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Dipak', 'last_name' => 'Saha', 'job_title' => 'VP', 'email' => 'dipak.saha1@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Gursimrat', 'last_name' => 'Singh', 'job_title' => 'Associate Director', 'email' => 'gursimrat.singh@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Samiksha', 'last_name' => 'Ade', 'job_title' => 'Senior Manager', 'email' => 'samiksha.ade@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Mahindra Life Insurance Company Limited', 'team' => '', 'first_name' => 'Nishita', 'last_name' => 'Goswami', 'job_title' => 'AVP', 'email' => 'nishita.goswami@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Securities Limited', 'team' => '', 'first_name' => 'Kratika', 'last_name' => 'Sachdev', 'job_title' => 'AVP', 'email' => 'kratika.sachdev@kotak.com', 'challenge' => 'Challenge 2: Education - Learning Recovery'],
            ['company' => 'Kotak Infrastructure Debt Fund Limited', 'team' => '', 'first_name' => 'Mohit', 'last_name' => 'Kachchhi', 'job_title' => 'AVP', 'email' => 'mohit.kachchhi@kotak.com', 'challenge' => 'Challenge 3: Disability Inclusion - Mobile Therapy'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Sonam', 'last_name' => 'Dumbre', 'job_title' => 'DVP', 'email' => 'sonam.dumbre@kotak.com', 'challenge' => 'Challenge 3: Disability Inclusion - Mobile Therapy'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Namita', 'last_name' => 'Khedkar', 'job_title' => 'DVP', 'email' => 'namita.khedkar@kotak.com', 'challenge' => 'Challenge 3: Disability Inclusion - Mobile Therapy'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Kashi', 'last_name' => 'Venkatesh', 'job_title' => 'AVP', 'email' => 'venkatesh.kashi@kotak.com', 'challenge' => 'Challenge 3: Disability Inclusion - Mobile Therapy'],
            ['company' => 'Kotak Mahindra Bank Limited', 'team' => '', 'first_name' => 'Ranjit', 'last_name' => 'Chamle', 'job_title' => 'VP', 'email' => 'ranjit.chamle@kotak.com', 'challenge' => 'Challenge 3: Disability Inclusion - Mobile Therapy'],
            ['company' => 'YES BANK', 'team' => '', 'first_name' => 'Aditi', 'last_name' => 'Sapru', 'job_title' => 'Manager - CSR Project & Engagement', 'email' => 'aditi.sapru@yes.bank.in', 'challenge' => ''],
            ['company' => 'YES BANK', 'team' => '', 'first_name' => 'Sibabrata', 'last_name' => 'Panigrahi', 'job_title' => 'Cluster Head', 'email' => 'sibabrata.panigrah@yes.bank.in', 'challenge' => ''],
            ['company' => 'YES BANK', 'team' => '', 'first_name' => 'Kamarali', 'last_name' => 'Shaikh', 'job_title' => 'Branch Manager', 'email' => 'kamarali.shaikh@yes.bank.in', 'challenge' => ''],
            ['company' => 'YES BANK', 'team' => '', 'first_name' => 'Aashee', 'last_name' => 'Shrivastava', 'job_title' => 'Senior Manager - Risk Management', 'email' => 'aashee.shrivastava@yes.bank.in', 'challenge' => ''],
            ['company' => 'YES Foundation', 'team' => '', 'first_name' => 'Ashu', 'last_name' => 'Sethi', 'job_title' => 'Vertical Head - HCM', 'email' => 'ashu.sethi@yes.bank.in', 'challenge' => ''],
        ];
    }
}
