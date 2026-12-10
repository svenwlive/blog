<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthenticationFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withoutVite();
    }

    public function test_invalid_registration_is_rejected(): void
    {
        User::factory()->create(['email' => 'taken@example.com']);
        $this->from('/register')->post('/register', [
            'name' => '', 'email' => 'taken@example.com',
            'password' => 'short', 'password_confirmation' => 'different',
        ])->assertRedirect('/register')->assertSessionHasErrors(['name', 'email', 'password']);
        $this->assertGuest();
    }

    public function test_invalid_credentials_do_not_sign_in(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);
        $this->from('/login')->post('/login', ['email' => $user->email, 'password' => 'incorrect'])
            ->assertRedirect('/login')->assertSessionHasErrors('email');
        $this->assertGuest();
    }

    public function test_login_attempts_are_rate_limited(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);
        for ($i = 0; $i < 5; $i++) {
            $this->post('/login', ['email' => $user->email, 'password' => 'incorrect']);
        }
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrect'])->assertTooManyRequests();
    }

    public function test_guests_are_redirected_from_protected_pages(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/profile')->assertRedirect('/login');
        $this->patch('/profile', [])->assertRedirect('/login');
    }

    public function test_authenticated_user_can_update_profile(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user)->get('/dashboard')->assertOk();
        $this->get('/profile')->assertOk();
        $this->patch('/profile', ['name' => 'New Name', 'email' => 'new@example.com'])
            ->assertRedirect('/profile');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'New Name', 'email' => 'new@example.com']);
    }

    public function test_profile_validation_preserves_existing_data_and_allows_own_email(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $this->actingAs($user)->from('/profile')->patch('/profile', ['name' => '', 'email' => $other->email])
            ->assertRedirect('/profile')->assertSessionHasErrors(['name', 'email']);
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => $user->name, 'email' => $user->email]);
        $this->patch('/profile', ['name' => 'Changed', 'email' => $user->email])
            ->assertRedirect('/profile')->assertSessionHasNoErrors();
    }

    public function test_guests_can_view_auth_forms_and_authenticated_users_are_redirected(): void
    {
        $this->get('/register')->assertOk();
        $this->get('/login')->assertOk();
        $this->actingAs(User::factory()->create())->get('/register')->assertRedirect('/dashboard');
        $this->get('/login')->assertRedirect('/dashboard');
    }

    public function test_a_user_can_log_in_and_out(): void
    {
        $user = User::factory()->create(['password' => Hash::make('password123')]);
        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])
            ->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user);
        $this->post('/logout')->assertRedirect('/');
        $this->assertGuest();
    }

    public function test_a_visitor_can_register_and_is_signed_in(): void
    {
        $response = $this->post('/register', [
            'name' => 'Jane Example', 'email' => 'jane@example.com',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ]);

        $response->assertRedirect('/dashboard');
        $user = User::where('email', 'jane@example.com')->firstOrFail();
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertAuthenticatedAs($user);
    }
}
