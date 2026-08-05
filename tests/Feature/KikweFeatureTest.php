<?php

namespace Tests\Feature;

use App\Models\Contract;
use App\Models\Property;
use App\Models\User;
use Database\Seeders\KikweSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class KikweFeatureTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'super_admin']);
    }

    public function test_kikwe_seeder_imports_data(): void
    {
        $this->seed(KikweSeeder::class);

        $this->assertSame(65, Contract::count());
        $this->assertSame(65, Property::whereHas('project', fn ($q) => $q->where('slug', 'kikwe-plots'))->count());

        $gift = Contract::where('total_amount', 0)->get();
        $this->assertSame(2, $gift->count());

        $multi = Contract::with('plots')->get()->filter(function ($c) {
            $pn = implode(',', array_column($c->plot_list, 'plot_number'));
            return str_contains($pn, '&');
        });
        $this->assertTrue($multi->count() > 15);
    }

    public function test_customer_chart_page_renders(): void
    {
        $this->seed(KikweSeeder::class);

        $this->actingAs($this->admin())
            ->get('/reports/customer-chart')
            ->assertOk()
            ->assertInertia(fn ($page) => $page->component('Reports/CustomerChart'));
    }

    public function test_customer_chart_pdf_downloads(): void
    {
        $this->seed(KikweSeeder::class);

        $this->actingAs($this->admin())
            ->get('/reports/customer-chart/pdf')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }

    public function test_multi_plot_contract_creation(): void
    {
        $this->seed(KikweSeeder::class);

        $plots = Property::take(2)->get();
        $client = \App\Models\Client::first();

        $this->actingAs($this->admin())
            ->post('/contracts', [
                'client_id' => $client->id,
                'property_id' => $plots[0]->id,
                'property_ids' => [$plots[0]->id, $plots[1]->id],
                'type' => 'sale',
                'total_amount' => (int) $plots[0]->price + (int) $plots[1]->price,
                'deposit_amount' => 0,
                'start_date' => now()->toDateString(),
            ])->assertRedirect();

        $contract = Contract::latest('id')->first();
        $this->assertSame(2, $contract->plots->count());
    }
}
