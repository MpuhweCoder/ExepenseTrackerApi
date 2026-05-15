<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_register_login_and_access_protected_routes(): void
    {
        $registerResponse = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerResponse->assertStatus(201)
            ->assertJsonStructure(['message', 'user' => ['id', 'name', 'email', 'created_at'], 'token']);

        $token = $registerResponse->json('token');
        $this->assertIsString($token);

        $loginResponse = $this->postJson('/api/login', [
            'email' => 'test@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200)
            ->assertJsonStructure(['message', 'user' => ['id', 'name', 'email', 'created_at'], 'token']);

        $loginToken = $loginResponse->json('token');
        $this->assertNotEmpty($loginToken);

        $protectedResponse = $this->withHeaders([
            'Authorization' => 'Bearer '.$loginToken,
        ])->getJson('/api/expenses');

        $protectedResponse->assertStatus(200);

        $logoutResponse = $this->withHeaders([
            'Authorization' => 'Bearer '.$loginToken,
        ])->postJson('/api/logout');

        $logoutResponse->assertStatus(200)
            ->assertJson(['message' => 'Logged out successfully.']);
    }
}
