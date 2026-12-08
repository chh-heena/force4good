<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\ContactEnquiry;
use App\Models\RewardsEnquiry;
use App\Models\User;
use App\Models\Volunteer;
use App\Models\VolunteerDocument;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AdminResourcesTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_and_search_all_managed_resources(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);

        $companyResponse = $this->actingAs($admin)->post(route('admin.companies.store'), [
            'name' => 'Good Company', 'contact_name' => 'Alex Admin', 'email' => 'company@example.test',
            'password' => 'password123', 'region' => 'india', 'industry' => 'Technology', 'employee_count' => 42,
        ]);
        $companyResponse->assertRedirect(route('admin.companies.index'));

        $nfpResponse = $this->actingAs($admin)->post(route('admin.nfps.store'), [
            'name' => 'Good Foundation', 'contact_name' => 'Nina Admin', 'email' => 'nfp@example.test',
            'password' => 'password123', 'region' => 'australia', 'cause' => 'Education',
        ]);
        $nfpResponse->assertRedirect(route('admin.nfps.index'));

        $volunteerResponse = $this->actingAs($admin)->post(route('admin.volunteers.store'), [
            'name' => 'Sam Volunteer', 'email' => 'volunteer@example.test', 'password' => 'password123',
            'region' => 'india', 'job_title' => 'Developer', 'company_id' => Company::query()->value('id'),
        ]);
        $volunteerResponse->assertRedirect(route('admin.volunteers.index'));

        $this->assertDatabaseHas('users', ['email' => 'volunteer@example.test', 'role' => User::ROLE_VOLUNTEER]);
        $this->assertDatabaseHas('nfps', ['name' => 'Good Foundation']);

        $this->actingAs($admin)->get(route('admin.volunteers.index', ['search' => 'Sam Volunteer']))
            ->assertOk()->assertSee('Sam Volunteer');
        $this->actingAs($admin)->get(route('admin.companies.index', ['search' => 'Technology']))
            ->assertOk()->assertSee('Good Company');
        $this->actingAs($admin)->get(route('admin.nfps.index', ['search' => 'Education']))
            ->assertOk()->assertSee('Good Foundation');

        $brandEnquiry = ContactEnquiry::query()->create([
            'name' => 'Brand Contact',
            'email' => 'brand@example.test',
            'message' => 'Brand engagement request',
            'type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT,
        ]);
        $employeeEnquiry = ContactEnquiry::query()->create([
            'name' => 'Employee Contact',
            'email' => 'employee@example.test',
            'message' => 'Employee engagement request',
            'type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT,
        ]);
        $feedbackEnquiry = ContactEnquiry::query()->create([
            'name' => 'Feedback Contact',
            'email' => 'feedback@example.test',
            'message' => 'Feedback from the site form',
            'type' => ContactEnquiry::TYPE_FEEDBACK,
        ]);

        $brandList = $this->actingAs($admin)
            ->get(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT, 'search' => 'Brand engagement']))
            ->assertOk()
            ->assertSee('Brand Contact')
            ->assertSee('name="type" value="brand_engagement"', false)
            ->assertSee('S.No.')
            ->assertDontSee('Employee Contact')
            ->assertDontSee('Feedback Contact')
            ->assertSee('class="badge badge-new"', false)
            ->assertSee('>New</span>', false)
            ->assertSee('class="actions"', false)
            ->assertSee("confirm('Delete this enquiry?')", false)
            ->assertSee('class="link-danger"', false);

        $this->assertStringNotContainsString('mailto:brand@example.test', $brandList->getContent());

        $this->actingAs($admin)->get(route('admin.engagement-enquiries.create', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]))
            ->assertOk()->assertSee('Create enquiry')->assertSee('name="email"', false);

        $this->actingAs($admin)->post(route('admin.engagement-enquiries.store'), [
            'name' => 'Admin Added Brand',
            'email' => 'added-brand@example.test',
            'message' => 'Added by admin',
            'status' => ContactEnquiry::STATUS_NEW,
            'type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]));

        $addedBrandEnquiry = ContactEnquiry::query()->where('email', 'added-brand@example.test')->firstOrFail();
        $this->actingAs($admin)->get(route('admin.engagement-enquiries.edit', $addedBrandEnquiry))
            ->assertOk()->assertSee('Admin Added Brand');

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $addedBrandEnquiry), [
            'name' => 'Edited Brand Contact',
            'email' => 'edited-brand@example.test',
            'message' => 'Edited by admin',
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]));

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $addedBrandEnquiry->id,
            'type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT,
            'name' => 'Edited Brand Contact',
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ]);

        $this->actingAs($admin)->delete(route('admin.engagement-enquiries.destroy', $addedBrandEnquiry))
            ->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]));

        $this->assertDatabaseMissing('contact_enquiries', ['id' => $addedBrandEnquiry->id]);

        $this->actingAs($admin)
            ->get(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT, 'search' => 'employee@example.test']))
            ->assertOk()
            ->assertSee('Employee Contact')
            ->assertDontSee('Brand Contact');

        $this->actingAs($admin)->get(route('admin.engagement-enquiries.create', ['type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT]))
            ->assertOk()->assertSee('Create enquiry');

        $this->actingAs($admin)->post(route('admin.engagement-enquiries.store'), [
            'name' => 'Admin Added Employee',
            'email' => 'added-employee@example.test',
            'message' => 'Added by admin',
            'status' => ContactEnquiry::STATUS_NEW,
            'type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT]));

        $addedEmployeeEnquiry = ContactEnquiry::query()->where('email', 'added-employee@example.test')->firstOrFail();
        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $addedEmployeeEnquiry), [
            'name' => 'Edited Employee Contact',
            'email' => 'edited-employee@example.test',
            'message' => 'Edited by admin',
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT]));

        $this->actingAs($admin)->get(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_FEEDBACK, 'search' => 'site form']))
            ->assertOk()->assertSee('Feedback Contact')->assertDontSee('Brand Contact');

        $this->actingAs($admin)->get(route('admin.engagement-enquiries.edit', $feedbackEnquiry))
            ->assertOk()->assertSee('Feedback Contact')->assertDontSee('value="converted"', false);

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $feedbackEnquiry), [
            'name' => $feedbackEnquiry->name,
            'email' => $feedbackEnquiry->email,
            'message' => $feedbackEnquiry->message,
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_FEEDBACK]));

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $feedbackEnquiry->id,
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ]);

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $employeeEnquiry), [
            'name' => $employeeEnquiry->name,
            'email' => $employeeEnquiry->email,
            'message' => $employeeEnquiry->message,
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT]));

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $employeeEnquiry->id,
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ]);

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $employeeEnquiry), [
            'name' => $employeeEnquiry->name,
            'email' => $employeeEnquiry->email,
            'message' => $employeeEnquiry->message,
            'status' => ContactEnquiry::STATUS_CONVERTED,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT]));

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $employeeEnquiry->id,
            'status' => ContactEnquiry::STATUS_CONVERTED,
        ]);

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $feedbackEnquiry), [
            'name' => $feedbackEnquiry->name,
            'email' => $feedbackEnquiry->email,
            'message' => $feedbackEnquiry->message,
            'status' => ContactEnquiry::STATUS_CONVERTED,
        ])
            ->assertSessionHasErrors('status');

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $brandEnquiry), [
            'name' => $brandEnquiry->name,
            'email' => $brandEnquiry->email,
            'message' => $brandEnquiry->message,
            'status' => ContactEnquiry::STATUS_CONTACTED,
            'type' => ContactEnquiry::TYPE_EMPLOYEE_ENGAGEMENT,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]));

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $brandEnquiry->id,
            'type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT,
        ]);

        $this->actingAs($admin)->put(route('admin.engagement-enquiries.update', $brandEnquiry), [
            'name' => $brandEnquiry->name,
            'email' => $brandEnquiry->email,
            'message' => $brandEnquiry->message,
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ])->assertRedirect(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]));

        $this->assertDatabaseHas('contact_enquiries', [
            'id' => $brandEnquiry->id,
            'status' => ContactEnquiry::STATUS_CONTACTED,
        ]);
    }

    public function test_admin_can_update_and_delete_rewards_enquiries(): void
    {
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $enquiry = RewardsEnquiry::query()->create([
            'name' => 'Taylor Contact', 'company' => 'Example Co', 'email' => 'taylor@example.test', 'status' => 'new',
        ]);

        $this->actingAs($admin)->put(route('admin.enquiries.update', $enquiry), [
            'name' => 'Taylor Contact', 'company' => 'Example Co', 'email' => 'taylor@example.test',
            'status' => 'contacted',
        ])->assertRedirect(route('admin.enquiries.index'));

        $this->assertDatabaseHas('rewards_enquiries', ['id' => $enquiry->id, 'status' => 'contacted']);

        $this->actingAs($admin)->delete(route('admin.enquiries.destroy', $enquiry))
            ->assertRedirect(route('admin.enquiries.index'));
        $this->assertDatabaseMissing('rewards_enquiries', ['id' => $enquiry->id]);
    }

    public function test_non_admin_cannot_use_resource_pages(): void
    {
        $user = User::factory()->create(['role' => User::ROLE_VOLUNTEER]);

        $this->actingAs($user)->get(route('admin.volunteers.index'))->assertRedirect(route('profile'));
        $this->actingAs($user)->get(route('admin.engagement-enquiries.index', ['type' => ContactEnquiry::TYPE_BRAND_ENGAGEMENT]))->assertRedirect(route('profile'));
        $this->actingAs($user)->post(route('admin.companies.store'))->assertRedirect(route('profile'));
    }

    public function test_admin_can_update_volunteer_document_status(): void
    {
        Storage::fake('public');
        $admin = User::factory()->create(['role' => User::ROLE_ADMIN]);
        $volunteer = Volunteer::factory()->create();
        $document = VolunteerDocument::query()->create([
            'volunteer_id' => $volunteer->id,
            'path' => UploadedFile::fake()->image('document.jpg')->store('volunteer-documents', 'public'),
        ]);

        $this->actingAs($admin)->get(route('admin.volunteers.index'))
            ->assertOk()
            ->assertSee('Verify Document')
            ->assertSee('Open full document')
            ->assertSee('<option value="pending" selected>Pending</option>', false);

        $this->actingAs($admin)->put(route('admin.volunteers.document.update', $volunteer), [
            'status' => VolunteerDocument::STATUS_REJECTED,
        ])->assertRedirect(route('admin.volunteers.index'));

        $this->assertDatabaseHas('volunteer_documents', ['id' => $document->id, 'status' => 'rejected']);

        $document->update(['status' => VolunteerDocument::STATUS_VERIFIED]);
        $this->actingAs($admin)->get(route('admin.volunteers.index'))
            ->assertSee('Verified')
            ->assertSee('class="document-verified"', false)
            ->assertSee("document.getElementById('document-modal-{$volunteer->id}').style.display='flex'", false);
    }
}
