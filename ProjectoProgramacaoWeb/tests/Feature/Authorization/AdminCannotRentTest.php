<?php

namespace Tests\Feature\Authorization;

use App\Models\Admin;
use App\Models\Client;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Route;
use Tests\TestCase;

class AdminCannotRentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Route::middleware(['web', 'not-admin', 'auth:client', 'can:rent'])
            ->get('/_t', fn () => 'ok');
    }

    public function test_admin_cannot_access_rent_route_and_gets_403_with_message(): void
    {
        $admins = [
            Admin::factory()->full()->create(),
            Admin::factory()->partial()->create(),
            Admin::factory()->readOnly()->create(),
        ];

        foreach ($admins as $admin) {
            $this->actingAs($admin, 'admin')
                ->get('/_t')
                ->assertStatus(403)
                ->assertSee('Contas de administração não podem efetuar alugueres.');
        }
    }

    public function test_client_can_access_rent_route(): void
    {
        $client = Client::factory()->create();

        $this->actingAs($client, 'client')
            ->get('/_t')
            ->assertStatus(200)
            ->assertSee('ok');
    }

    public function test_guest_is_redirected_to_login_from_rent_route(): void
    {
        $this->get('/_t')->assertRedirect(route('login'));
    }

    public function test_custom_404_error_page_renders(): void
    {
        $this->get('/pagina-inexistente-404')
            ->assertStatus(404)
            ->assertSee('Página não encontrada');
    }
}
