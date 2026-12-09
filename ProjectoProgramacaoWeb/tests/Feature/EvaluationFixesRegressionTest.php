<?php

namespace Tests\Feature;

use App\Enums\RentalStatus;
use App\Models\Admin;
use App\Models\Client;
use App\Models\Equipment;
use App\Models\Location;
use App\Models\Order;
use App\Models\RentalRecord;
use App\Models\Technician;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EvaluationFixesRegressionTest extends TestCase
{
    use RefreshDatabase;

    public function test_paying_rental_starting_today_activates_it_immediately(): void
    {
        $client = Client::factory()->create();
        $unit = Equipment::factory()->create();

        $rental = RentalRecord::factory()->create([
            'id_user' => $client->id_user,
            'order_status' => RentalStatus::PendingPayment,
            'rental_date' => today()->toDateString(),
            'max_return_date' => today()->addDays(2)->toDateString(),
            'price' => 250.00,
        ]);
        $rental->equipment()->attach($unit->pin);

        $this->actingAs($client, 'client')
            ->post(route('payment.store', $rental), [
                'card_holder' => $client->name,
                'card_number' => '4242 4242 4242 4242',
                'card_expiry' => now()->addYears(2)->format('m/y'),
                'card_cvc' => '123',
            ])
            ->assertRedirect(route('payment.confirmation', $rental));

        $rental->refresh();
        $this->assertSame(RentalStatus::Active, $rental->order_status);

        $this->actingAs($client, 'client')
            ->get(route('payment.confirmation', $rental))
            ->assertStatus(200)
            ->assertSee('Aluguer ativo');
    }

    public function test_lead_technician_persists_and_shows_badge_on_admin_order_page(): void
    {
        $admin = Admin::factory()->partial()->create();
        $techA = Technician::factory()->create(['name' => 'Ana Técnica', 'status' => 1]);
        $techB = Technician::factory()->create(['name' => 'Bruno Técnico', 'status' => 1]);
        $order = Order::factory()->support()->create([
            'status' => 'approved',
            'technician' => $techA->id_technician,
        ]);
        $order->technicians()->sync([$techA->id_technician, $techB->id_technician]);

        $this->actingAs($admin, 'admin')
            ->put(route('admin.orders.update', $order), [
                'status' => 'approved',
                'technicians' => [$techA->id_technician, $techB->id_technician],
                'lead_technician' => $techB->id_technician,
            ])
            ->assertRedirect(route('admin.orders.show', $order));

        $order->refresh();
        $this->assertSame($techB->id_technician, (int) $order->technician);

        $response = $this->actingAs($admin, 'admin')
            ->get(route('admin.orders.show', $order))
            ->assertStatus(200);

        $response->assertSee('Responsável');
        $response->assertSee('value="'.$techB->id_technician.'"', false);
    }

    public function test_admin_return_rejects_future_date_and_allows_today_for_early_delivered_rental(): void
    {
        $admin = Admin::factory()->partial()->create();
        $rental = RentalRecord::factory()->create([
            'order_status' => RentalStatus::Active,
            'rental_date' => today()->addDays(5)->toDateString(),
            'max_return_date' => today()->addDays(10)->toDateString(),
        ]);

        // Future return date rejected
        $this->actingAs($admin, 'admin')
            ->from(route('admin.rentals.show', $rental))
            ->post(route('admin.rentals.return', $rental), [
                'return_date' => today()->addDays(6)->toDateString(),
            ])
            ->assertSessionHasErrors('return_date');

        // Returning today succeeds even when rental_date was in the future (early delivery)
        $this->actingAs($admin, 'admin')
            ->post(route('admin.rentals.return', $rental), [
                'return_date' => today()->toDateString(),
            ])
            ->assertRedirect(route('admin.rentals.show', $rental))
            ->assertSessionHas('success');

        $this->assertSame(RentalStatus::Returned, $rental->fresh()->order_status);
    }

    public function test_technician_municipality_updates_gps_even_when_default_lat_lng_submitted(): void
    {
        $admin = Admin::factory()->partial()->create();
        $expected = config('rentals.municipalities.Ribeira Grande');

        $this->actingAs($admin, 'admin')
            ->post(route('admin.technicians.store'), [
                'name' => 'Carlos GPS',
                'phone' => '912000111',
                'status' => 1,
                'base_name' => 'Base RG',
                'base_address' => 'Rua da Matriz 10',
                'municipality' => 'Ribeira Grande',
                'latitude' => '37.7412',
                'longitude' => '-25.6756',
            ])
            ->assertRedirect(route('admin.technicians.index'));

        $tech = Technician::where('name', 'Carlos GPS')->firstOrFail();
        $this->assertEqualsWithDelta((float) $expected[0], (float) $tech->baseLocation->latitude, 0.0001);
        $this->assertEqualsWithDelta((float) $expected[1], (float) $tech->baseLocation->longitude, 0.0001);
    }

    public function test_worksite_edit_does_not_duplicate_municipality_and_validates_postal_code_and_modal_quotes(): void
    {
        $client = Client::factory()->create();

        $this->actingAs($client, 'client')
            ->post(route('client.worksites.store'), [
                'name' => 'Obra Calheta',
                'address' => 'Rua da Calheta, 12',
                'postal_code' => '9560-010',
                'municipality' => 'Lagoa',
            ])
            ->assertRedirect(route('client.worksites.index'));

        $worksite = Location::where('id_user', $client->id_user)->firstOrFail();
        $this->assertSame('Rua da Calheta, 12, Lagoa', $worksite->address);

        // Index modal must not double-escape quotes
        $this->actingAs($client, 'client')
            ->get(route('client.worksites.index'))
            ->assertStatus(200)
            ->assertDontSee('&amp;quot;', false);

        // Invalid postal code rejected
        $this->actingAs($client, 'client')
            ->from(route('client.worksites.edit', $worksite))
            ->put(route('client.worksites.update', $worksite), [
                'name' => 'Obra Calheta',
                'address' => 'Rua da Calheta, 12, Lagoa',
                'postal_code' => 'abc',
                'municipality' => 'Ponta Delgada',
            ])
            ->assertSessionHasErrors('postal_code');

        // Updating municipality replaces old municipality instead of concatenating
        $this->actingAs($client, 'client')
            ->put(route('client.worksites.update', $worksite), [
                'name' => 'Obra Calheta',
                'address' => 'Rua da Calheta, 12, Lagoa',
                'postal_code' => '9500-100',
                'municipality' => 'Ponta Delgada',
            ])
            ->assertRedirect(route('client.worksites.index'));

        $this->assertSame('Rua da Calheta, 12, Ponta Delgada', $worksite->fresh()->address);
    }

    public function test_home_prioritizes_available_equipment_and_displays_hero_date_errors(): void
    {
        $rentedUnit = Equipment::factory()->create();
        $activeRental = RentalRecord::factory()->active()->create();
        $activeRental->equipment()->attach($rentedUnit->pin);

        $availableUnits = Equipment::factory()->count(8)->create();

        $home = $this->get(route('home'))->assertStatus(200);
        $featuredPins = $home->viewData('featuredEquipment')->pluck('pin')->all();
        $this->assertNotContains($rentedUnit->pin, $featuredPins);
        $this->assertCount(8, $featuredPins);

        // Inverted hero dates redirect back to / and render Portuguese error while keeping input
        $from = today()->addDays(10)->toDateString();
        $until = today()->addDays(5)->toDateString();
        $this->from(route('home'))
            ->followingRedirects()
            ->get(route('catalog.index', ['q' => 'Gerador', 'from' => $from, 'until' => $until]))
            ->assertStatus(200)
            ->assertSee('A data de fim deve ser igual ou posterior à data de início.')
            ->assertSee('value="Gerador"', false);
    }

    public function test_admin_403_page_is_localized_in_portuguese_and_clients_pagination_keeps_tab(): void
    {
        $readOnly = Admin::factory()->readOnly()->create();

        $this->actingAs($readOnly, 'admin')
            ->get(route('admin.admins.index'))
            ->assertStatus(403)
            ->assertSee('Não tem permissão para aceder a esta página ou realizar esta ação.')
            ->assertDontSee('This action is unauthorized.');

        Client::factory()->count(15)->create();

        $dashboard = $this->actingAs($readOnly, 'admin')
            ->get(route('admin.dashboard', ['tab' => 'stats', 'eq_filter' => 1, 'include_active' => 1]))
            ->assertStatus(200);

        $clientsPaginator = $dashboard->viewData('clients');
        $page2Url = $clientsPaginator->url(2);
        $this->assertStringContainsString('tab=clients', $page2Url);
        $this->assertStringNotContainsString('tab=stats', $page2Url);
    }
}
