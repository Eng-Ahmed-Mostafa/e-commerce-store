<?php

namespace Tests\Feature;

use App\Livewire\Auth\LoginForm;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Where each kind of account lands after signing in, and who is allowed on the
 * admin screens. Admins used to be dropped on the customer dashboard after
 * login even though the panel is theirs.
 */
class AuthRedirectTest extends TestCase
{
    use RefreshDatabase;

    private function admin(): User
    {
        return User::factory()->create(['role' => 'admin', 'password' => bcrypt('password')]);
    }

    private function customer(): User
    {
        return User::factory()->create(['role' => 'user', 'password' => bcrypt('password')]);
    }

    public function test_home_route_follows_the_role(): void
    {
        $this->assertSame(route('admin.dashboard'), $this->admin()->homeRoute());
        $this->assertSame(route('dashboard'), $this->customer()->homeRoute());
    }

    public function test_admin_lands_on_the_admin_dashboard_after_the_login_form(): void
    {
        $admin = $this->admin();

        Livewire::test(LoginForm::class)
            ->set('email', $admin->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('admin.dashboard'));

        $this->assertAuthenticatedAs($admin);
    }

    public function test_customer_lands_on_the_customer_dashboard_after_the_login_form(): void
    {
        $customer = $this->customer();

        Livewire::test(LoginForm::class)
            ->set('email', $customer->email)
            ->set('password', 'password')
            ->call('login')
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($customer);
    }

    public function test_admin_lands_on_the_admin_dashboard_through_the_login_controller(): void
    {
        $admin = $this->admin();

        $this->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_customer_lands_on_the_customer_dashboard_through_the_login_controller(): void
    {
        $customer = $this->customer();

        $this->post('/login', ['email' => $customer->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_admin_returns_to_the_admin_page_that_sent_them_to_login(): void
    {
        $admin = $this->admin();

        $this->withSession(['url.intended' => url('/admin/products')])
            ->post('/login', ['email' => $admin->email, 'password' => 'password'])
            ->assertRedirect(url('/admin/products'));
    }

    public function test_customer_does_not_follow_an_intended_admin_page(): void
    {
        $customer = $this->customer();

        $this->withSession(['url.intended' => url('/admin/products')])
            ->post('/login', ['email' => $customer->email, 'password' => 'password'])
            ->assertRedirect(route('dashboard'));
    }

    public function test_customer_keeps_an_intended_page_of_their_own(): void
    {
        $customer = $this->customer();

        $this->withSession(['url.intended' => url('/orders')])
            ->post('/login', ['email' => $customer->email, 'password' => 'password'])
            ->assertRedirect(url('/orders'));
    }

    public function test_admin_can_open_the_admin_dashboard(): void
    {
        $this->actingAs($this->admin())
            ->get('/admin/dashboard')
            ->assertOk();
    }

    public function test_customer_is_kept_out_of_the_admin_dashboard(): void
    {
        $this->actingAs($this->customer())
            ->get('/admin/dashboard')
            ->assertForbidden();
    }

    public function test_guest_is_sent_to_the_login_page(): void
    {
        $this->get('/admin/dashboard')->assertRedirect(route('login'));
    }
}
