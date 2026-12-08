<?php

namespace Tests\Feature;

use App\Mail\ContactEnquiryConfirmation;
use App\Mail\ContactEnquiryReceived;
use App\Models\Company;
use App\Models\Nfp;
use App\Models\Volunteer;
use Database\Seeders\RankSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class PublicFormsTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_can_submit_about_brand_and_employee_contact_forms(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);
        Mail::fake();

        $this->get(route('partner.brand'))
            ->assertOk()
            ->assertSee('value="brand_engagement"', false);

        $this->get(route('partner.employee'))
            ->assertOk()
            ->assertSee('value="employee_engagement"', false);

        $this->from(route('about'))
            ->post(route('contact.store'), [
                'name' => 'Priya Mehta',
                'email' => 'priya@example.com',
                'message' => 'We want Force4Good for our company.',
                'type' => 'about',
                'cf-turnstile-response' => 'valid-turnstile-token',
            ])
            ->assertRedirect(route('about').'#contact');

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'priya@example.com',
            'type' => 'about',
        ]);

        $this->from(route('partner.brand'))
            ->post(route('contact.store'), [
                'name' => 'Brand Contact',
                'email' => 'brand@example.com',
                'message' => 'Please tell me about brand engagement.',
                'type' => 'brand_engagement',
                'cf-turnstile-response' => 'valid-turnstile-token',
            ])
            ->assertRedirect(route('partner.brand').'#contact');

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'brand@example.com',
            'type' => 'brand_engagement',
            'status' => 'new',
        ]);

        $this->from(route('partner.employee'))
            ->post(route('contact.store'), [
                'name' => 'Employee Contact',
                'email' => 'employee@example.com',
                'message' => 'Please tell me about employee engagement.',
                'type' => 'employee_engagement',
                'cf-turnstile-response' => 'valid-turnstile-token',
            ])
            ->assertRedirect(route('partner.employee').'#contact');

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'employee@example.com',
            'type' => 'employee_engagement',
            'status' => 'new',
        ]);
    }

    public function test_guest_can_submit_rewards_enquiry_form(): void
    {
        $this->from(route('rewards'))
            ->post(route('rewards.enquiry.store'), [
                'name' => 'Alex Taylor',
                'job_title' => 'Head of CSR',
                'company' => 'Unilever',
                'email' => 'alex@example.com',
                'phone' => '+91 98765 43210',
            ])
            ->assertRedirect(route('rewards').'?#contact');

        $this->assertDatabaseHas('rewards_enquiries', [
            'email' => 'alex@example.com',
            'company' => 'Unilever',
            'status' => 'new',
        ]);
    }

    public function test_volunteer_join_page_renders_company_field_and_nfp_repeater(): void
    {
        $this->get(route('volunteer-join'))
            ->assertOk()
            ->assertSee('Company / organisation')
            ->assertSee('id="f-company"', false)
            ->assertSee('id="nfp-list"', false)
            ->assertSee('Not for Profits you', false)
            ->assertSee('their website')
            ->assertSee('id="review-content"', false)
            ->assertSee('Review your profile')
            ->assertSee('class="error-msg"', false);
    }

    public function test_join_page_lists_current_volunteers_in_the_force_sidebar(): void
    {
        $this->seed(RankSeeder::class);
        $company = Company::factory()->create(['name' => 'HSBC India']);
        Volunteer::factory()->create([
            'name' => 'Priya Mehta',
            'company_id' => $company->id,
            'total_hours' => 30,
        ]);
        Volunteer::factory()->count(4)->create(['total_hours' => 8]);
        Volunteer::factory()->create([
            'name' => 'Lowest Hours Member',
            'total_hours' => 1,
        ]);

        $this->get(route('volunteer-join'))
            ->assertOk()
            ->assertSee('Already in the Force')
            ->assertSee('Priya Mehta')
            ->assertSee('HSBC India')
            ->assertSee('30 hrs')
            ->assertSee('+ 2 more volunteers')
            ->assertDontSee('Lowest Hours Member');
    }

    public function test_nfp_join_page_lists_registered_organisations_in_the_sidebar(): void
    {
        Nfp::factory()->create([
            'name' => 'Teach For India',
            'cause' => '📚 Education',
        ]);
        foreach ([1, 2, 3, 4] as $index) {
            Nfp::factory()->create(['name' => 'Zebra Trust '.$index]);
        }

        $this->get(route('nfp-join'))
            ->assertOk()
            ->assertSee('Register your Not for Profit')
            ->assertSee('Tell us about your organisation')
            ->assertSee('Already on Force4Good')
            ->assertSee('Teach For India')
            ->assertSee('+ 1 more organisations')
            ->assertDontSee('Zebra Trust 4');
    }

    public function test_company_join_page_lists_registered_companies_in_the_sidebar(): void
    {
        Company::factory()->create([
            'name' => 'Unilever',
            'industry' => 'Consumer Goods',
        ]);
        foreach ([1, 2, 3, 4] as $index) {
            Company::factory()->create(['name' => 'Zeta Corp '.$index]);
        }

        $this->get(route('company-join'))
            ->assertOk()
            ->assertSee('Register your company')
            ->assertSee('Tell us about your company')
            ->assertSee('Already on Force4Good')
            ->assertSee('Unilever')
            ->assertSee('+ 1 more companies')
            ->assertDontSee('Zeta Corp 4');
    }

    public function test_terms_page_renders_legal_content(): void
    {
        $this->get(route('terms'))
            ->assertOk()
            ->assertSee('Terms &amp; Conditions', false)
            ->assertSee('Effective date: 1 June 2026')
            ->assertSee('Last updated: 5 October 2026')
            ->assertSee('Version 1.0 · 2026/27')
            ->assertSee('About Force4Good')
            ->assertSee('Key definitions')
            ->assertSee('class="def-table"', false)
            ->assertSee('hello@humanityinbusiness.com.au')
            ->assertSee('© 2026/27 Force4Good');
    }

    public function test_contact_form_requires_fields(): void
    {
        $this->from(route('about'))
            ->post(route('contact.store'), [])
            ->assertRedirect(route('about').'#contact')
            ->assertSessionHasErrors(['name', 'email', 'message', 'cf-turnstile-response']);
    }

    public function test_contact_form_does_not_save_or_send_mail_when_turnstile_rejects_token(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => false]),
        ]);
        Mail::fake();

        $this->from(route('about'))
            ->post(route('contact.store'), [
                'name' => 'Automated sender',
                'email' => 'bot@example.com',
                'message' => 'Automated message',
                'type' => 'about',
                'cf-turnstile-response' => 'invalid-turnstile-token',
            ])
            ->assertRedirect(route('about').'#contact')
            ->assertSessionHasErrors(['cf-turnstile-response']);

        $this->assertDatabaseMissing('contact_enquiries', ['email' => 'bot@example.com']);
        Mail::assertNotSent(ContactEnquiryReceived::class);
        Mail::assertNotSent(ContactEnquiryConfirmation::class);
    }

    public function test_feedback_page_renders(): void
    {
        config(['services.turnstile.site_key' => 'test-site-key']);

        $this->get(route('feedback'))
            ->assertOk()
            ->assertSee('Tell us what’s not working')
            ->assertSee('name="type"', false)
            ->assertSee('value="feedback"', false)
            ->assertSee('class="cf-turnstile"', false)
            ->assertSee('data-sitekey="test-site-key"', false);
    }

    public function test_guest_can_submit_beta_feedback(): void
    {
        config([
            'services.turnstile.site_key' => 'test-site-key',
            'services.turnstile.secret_key' => 'test-secret-key',
        ]);
        Http::fake([
            'https://challenges.cloudflare.com/turnstile/v0/siteverify' => Http::response(['success' => true]),
        ]);

        $this->from(route('feedback'))
            ->post(route('contact.store'), [
                'name' => 'Priya Mehta',
                'email' => 'priya@example.com',
                'message' => 'The search clear button does not reset the list.',
                'type' => 'feedback',
                'cf-turnstile-response' => 'valid-turnstile-token',
            ])
            ->assertRedirect(route('feedback').'#feedback-form')
            ->assertSessionHas('status');

        $this->assertDatabaseHas('contact_enquiries', [
            'email' => 'priya@example.com',
            'type' => 'feedback',
            'status' => 'new',
        ]);
    }

    public function test_volunteer_join_requires_nfp_website_when_logging_history(): void
    {
        $this->seed(RankSeeder::class);

        $this->postJson(route('register.volunteer'), [
            'name' => 'Priya Mehta',
            'email' => 'priya.join@example.com',
            'password' => 'password1',
            'job_title' => 'Analyst',
            'company' => 'HSBC India',
            'bio' => 'I volunteer because I want to help.',
            'nfps' => [
                [
                    'name' => 'Teach For India',
                    'hrs' => 8,
                    'date' => now()->toDateString(),
                ],
            ],
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['nfps.0.website']);
    }

    public function test_volunteer_join_reuses_nfp_with_the_same_website(): void
    {
        $this->seed(RankSeeder::class);

        $this->postJson(route('register.volunteer'), [
            'name' => 'Priya Mehta',
            'email' => 'priya.join@example.com',
            'password' => 'password1',
            'job_title' => 'Analyst',
            'company' => 'HSBC India',
            'bio' => 'I volunteer because I want to help.',
            'nfps' => [
                [
                    'name' => 'Teach For India',
                    'website' => 'https://www.teachforindia.org',
                    'hrs' => 8,
                    'date' => now()->toDateString(),
                ],
            ],
        ])->assertOk();

        $this->post(route('logout'));

        $this->postJson(route('register.volunteer'), [
            'name' => 'Arjun Shah',
            'email' => 'arjun.join@example.com',
            'password' => 'password1',
            'job_title' => 'Manager',
            'company' => 'Infosys',
            'bio' => 'I volunteer on weekends.',
            'nfps' => [
                [
                    'name' => 'TFI',
                    'website' => 'https://teachforindia.org',
                    'hrs' => 4,
                    'date' => now()->toDateString(),
                ],
            ],
        ])->assertOk();

        $this->assertSame(1, Nfp::query()->where('website', 'https://teachforindia.org')->count());
        $this->assertDatabaseHas('nfps', [
            'name' => 'Teach For India',
            'website' => 'https://teachforindia.org',
        ]);
    }
}
