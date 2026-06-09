<?php

use App\Models\User;

test('a guest can register a new customer account via API', function () {
    $response = $this->postJson('/api/v1/register', [
        'name' => 'API Customer',
        'email' => 'api_customer@example.com',
        'password' => 'Password@123',
        'password_confirmation' => 'Password@123',
    ]);

    $response->assertStatus(201)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => ['id', 'name', 'email', 'role', 'created_at'],
                'access_token',
                'token_type'
            ]
        ]);

    $this->assertDatabaseHas('users', [
        'email' => 'api_customer@example.com',
        'role' => 'customer',
    ]);
});

test('registration validation fails with invalid data', function () {
    $response = $this->postJson('/api/v1/register', [
        'name' => '',
        'email' => 'invalid-email',
        'password' => '123',
        'password_confirmation' => '1234',
    ]);

    $response->assertStatus(422)
        ->assertJsonStructure([
            'success',
            'message',
            'errors',
            'data'
        ]);
});

test('a user can login and retrieve access token via API', function () {
    $user = User::factory()->create([
        'email' => 'login_api@example.com',
        'password' => bcrypt('Password@123'),
        'role' => 'customer',
    ]);

    $response = $this->postJson('/api/v1/login', [
        'email' => 'login_api@example.com',
        'password' => 'Password@123',
    ]);

    $response->assertStatus(200)
        ->assertJsonStructure([
            'success',
            'message',
            'data' => [
                'user' => ['id', 'name', 'email', 'role'],
                'access_token',
                'token_type'
            ]
        ]);
});

test('login validation fails with wrong credentials', function () {
    $user = User::factory()->create([
        'email' => 'login_wrong@example.com',
        'password' => bcrypt('Password@123'),
    ]);

    $response = $this->postJson('/api/v1/login', [
        'email' => 'login_wrong@example.com',
        'password' => 'WrongPassword',
    ]);

    $response->assertStatus(401)
        ->assertJson([
            'success' => false,
            'message' => 'Invalid credentials',
        ]);
});

test('an authenticated user can fetch their profile via API', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->getJson('/api/v1/profile');

    $response->assertStatus(200)
        ->assertJsonFragment([
            'email' => $user->email,
            'name' => $user->name,
        ]);
});

test('an authenticated user can logout via API', function () {
    $user = User::factory()->create();
    $token = $user->createToken('test_token')->plainTextToken;

    $response = $this->withHeader('Authorization', 'Bearer ' . $token)
        ->postJson('/api/v1/logout');

    $response->assertStatus(200)
        ->assertJson([
            'success' => true,
            'message' => 'User logged out successfully',
        ]);

    expect($user->tokens()->count())->toBe(0);
});
