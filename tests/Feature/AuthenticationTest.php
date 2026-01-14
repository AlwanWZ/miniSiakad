<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Test login page is accessible
     */
    public function test_login_page_is_accessible()
    {
        $response = $this->get('/login');
        $response->assertStatus(200);
        $response->assertViewIs('auth.login');
    }

    /**
     * Test register page is accessible
     */
    public function test_register_page_is_accessible()
    {
        $response = $this->get('/register');
        $response->assertStatus(200);
        $response->assertViewIs('auth.register');
    }

    /**
     * Test login with valid NIM and password
     */
    public function test_login_with_valid_credentials()
    {
        $user = User::create([
            'nim' => '12345678',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $response = $this->post('/login', [
            'nim' => '12345678',
            'password' => '12345678',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }

    /**
     * Test login with invalid NIM
     */
    public function test_login_with_invalid_nim()
    {
        $response = $this->post('/login', [
            'nim' => 'invalid_nim',
            'password' => 'password123',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    /**
     * Test login with wrong password
     */
    public function test_login_with_wrong_password()
    {
        User::create([
            'nim' => '12345678',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('correct_password'),
        ]);

        $response = $this->post('/login', [
            'nim' => '12345678',
            'password' => 'wrong_password',
        ]);

        $response->assertSessionHasErrors();
        $this->assertGuest();
    }

    /**
     * Test successful registration
     */
    public function test_user_can_register()
    {
        $response = $this->post('/register', [
            'nim' => '98765432',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'terms' => 'on',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertDatabaseHas('users', [
            'nim' => '98765432',
            'name' => 'John Doe',
            'email' => 'john@example.com',
        ]);
    }

    /**
     * Test registration with duplicate NIM
     */
    public function test_registration_with_duplicate_nim()
    {
        User::create([
            'nim' => '12345678',
            'name' => 'Existing User',
            'email' => 'existing@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->post('/register', [
            'nim' => '12345678',
            'first_name' => 'John',
            'last_name' => 'Doe',
            'email' => 'john@example.com',
            'password' => 'Password123',
            'password_confirmation' => 'Password123',
            'terms' => 'on',
        ]);

        $response->assertSessionHasErrors('nim');
    }

    /**
     * Test dashboard requires authentication
     */
    public function test_dashboard_requires_authentication()
    {
        $response = $this->get('/dashboard');
        $response->assertRedirect('/login');
    }

    /**
     * Test authenticated user can access dashboard
     */
    public function test_authenticated_user_can_access_dashboard()
    {
        $user = User::create([
            'nim' => '12345678',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->actingAs($user)->get('/dashboard');
        $response->assertStatus(200);
        $response->assertViewIs('dashboard');
    }

    /**
     * Test logout
     */
    public function test_user_can_logout()
    {
        $user = User::create([
            'nim' => '12345678',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('password123'),
        ]);

        $response = $this->actingAs($user)->post('/logout');
        $response->assertRedirect('/');
        $this->assertGuest();
    }

    /**
     * Test remember me functionality
     */
    public function test_remember_me_creates_persistent_session()
    {
        $user = User::create([
            'nim' => '12345678',
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => bcrypt('12345678'),
        ]);

        $response = $this->post('/login', [
            'nim' => '12345678',
            'password' => '12345678',
            'remember' => 'on',
        ]);

        $response->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
    }
}
