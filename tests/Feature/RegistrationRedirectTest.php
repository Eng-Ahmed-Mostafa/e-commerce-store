<?php

namespace Tests\Feature;

use App\Livewire\Auth\RegisterForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Where a new account lands after signing up, and where an already signed-in
 * account goes when it opens the login or register page. Registration used to
 * point at /home, which is not a route in this app.
 */
class RegistrationRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_the_register_form_signs_the_new_account_in_and_lands_on_its_dashboard(): void
    {
        Livewire::test(RegisterForm::class)
            ->set('name', 'New Customer')
            ->set('email', 'new.customer@example.com')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->call('register')
            ->assertRedirect(route('dashboard'));

        $user = User::where('email', 'new.customer@example.com')->first();

        $this->assertNotNull($user);
        $this->assertSame('user', $user->role);
        $this->assertAuthenticatedAs($user);
    }

    public function test_the_register_controller_lands_the_new_account_on_its_dashboard(): void
    {
        $this->post('/register', [
            'name' => 'Controller Customer',
            'email' => 'controller.customer@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('dashboard'));

        $this->assertAuthenticated();
    }

    public function test_the_register_controller_no_longer_points_at_a_home_path(): void
    {
        $response = $this->post('/register', [
            'name' => 'Route Check',
            'email' => 'route.check@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $this->assertStringNotContainsString('/home', (string) $response->headers->get('Location'));
    }

    public function test_signed_in_customer_opening_register_goes_to_their_dashboard(): void
    {
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)->get('/register')->assertRedirect(route('dashboard'));
    }

    public function test_signed_in_admin_opening_register_goes_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/register')->assertRedirect(route('admin.dashboard'));
    }

    public function test_signed_in_admin_opening_login_goes_to_the_admin_dashboard(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);

        $this->actingAs($admin)->get('/login')->assertRedirect(route('admin.dashboard'));
    }

    public function test_signed_in_customer_opening_login_goes_to_their_dashboard(): void
    {
        $customer = User::factory()->create(['role' => 'user']);

        $this->actingAs($customer)->get('/login')->assertRedirect(route('dashboard'));
    }
}
