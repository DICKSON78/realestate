<?php

namespace Tests\Feature;

use App\Models\Client;
use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Database\Seeders\KikweSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PublicSiteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(KikweSeeder::class);
    }

    public function test_guest_visits_home(): void
    {
        $this->get('/')->assertOk()->assertInertia(fn ($page) => $page->component('Public/Home'));
    }

    public function test_auth_flow_pages_render(): void
    {
        $this->get('/login')->assertOk();
        $this->get('/register')->assertOk();
        $this->get('/forgot-password')->assertOk();
        $this->get('/reset-password/abc123')->assertOk();
    }

    public function test_public_pages_render(): void
    {
        $this->get('/about')->assertOk();
        $this->get('/activities')->assertOk();
        $this->get('/blog')->assertOk();
        $this->get('/contact')->assertOk();
        $this->get('/our-projects')->assertOk();
        $this->get('/our-properties')->assertOk();
    }

    public function test_public_property_show_render(): void
    {
        $property = Property::first();
        $this->get("/our-properties/{$property->id}")->assertOk();
    }

    public function test_public_project_show_render(): void
    {
        $project = Property::first()->project;
        $this->get("/our-projects/{$project->id}")->assertOk();
    }

    public function test_contact_inquiry_store(): void
    {
        $this->post('/contact/inquiry', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'phone' => '+255700000000',
            'message' => 'I am interested in a plot.',
        ])->assertRedirect();

        $this->assertDatabaseHas('inquiries', ['email' => 'test@example.com']);
    }

    public function test_contract_status_workflow(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $contract = Contract::first();

        $this->actingAs($admin)
            ->post("/contracts/{$contract->id}/status", ['status' => 'pending_approval'])
            ->assertRedirect();

        $this->assertSame('pending_approval', $contract->fresh()->status);

        $this->actingAs($admin)
            ->post("/contracts/{$contract->id}/status", ['status' => 'active'])
            ->assertRedirect();

        $contract->refresh();
        $this->assertSame('active', $contract->status);
        $this->assertNotNull($contract->approved_at);
        $this->assertNotNull($contract->signed_date);
    }

    public function test_manual_payment_record(): void
    {
        $admin = User::factory()->create(['role' => 'super_admin']);
        $contract = Contract::first();

        $this->actingAs($admin)
            ->post('/payments', [
                'contract_id' => $contract->id,
                'amount' => 100000,
                'payment_method' => 'cash',
                'payment_date' => now()->toDateString(),
            ])->assertRedirect();

        $this->assertDatabaseHas('contract_payments', [
            'contract_id' => $contract->id,
            'amount' => 100000,
        ]);
    }
}
