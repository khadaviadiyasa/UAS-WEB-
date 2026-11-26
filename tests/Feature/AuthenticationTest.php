<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_screen_can_be_rendered(): void
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertSee('Masuk ke Sistem');
    }

    public function test_users_can_authenticate_using_valid_credentials(): void
    {
        $user = User::create([
            'name' => 'John Operator',
            'email' => 'john@cargotrace.com',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $response = $this->post('/login', [
            'email' => 'john@cargotrace.com',
            'password' => 'password123',
        ]);

        $this->assertAuthenticated();
        $response->assertRedirect(route('dashboard'));
    }

    public function test_users_cannot_authenticate_with_invalid_password(): void
    {
        $user = User::create([
            'name' => 'John Operator',
            'email' => 'john@cargotrace.com',
            'password' => Hash::make('password123'),
            'role' => User::ROLE_OPERATOR,
        ]);

        $this->post('/login', [
            'email' => 'john@cargotrace.com',
            'password' => 'wrong-password',
        ]);

        $this->assertGuest();
    }

    public function test_unauthenticated_user_cannot_access_dashboard(): void
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect(route('login'));
    }

    public function test_new_customer_can_register(): void
    {
        $response = $this->post('/register', [
            'name' => 'Alice Customer',
            'email' => 'alice@client.com',
            'company_name' => 'Alice Trading Ltd',
            'phone' => '+62 811-1234-567',
            'password' => 'SecurePass123!',
            'password_confirmation' => 'SecurePass123!',
        ]);

        $this->assertAuthenticated();
        $this->assertDatabaseHas('users', [
            'email' => 'alice@client.com',
            'role' => User::ROLE_CUSTOMER,
        ]);
        $response->assertRedirect(route('dashboard'));
    }
}

