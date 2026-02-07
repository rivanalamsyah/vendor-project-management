<?php

use App\\Infrastructure\\Persistence\\Eloquent\\Models\\User;

it('can register via api and returns token', function () {
    $response = $this->postJson('/api/register', [
        'name' => 'API User',
        'email' => 'api-test@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertStatus(201);
    $response->assertJsonStructure(['user' => ['id','name','email'], 'token', 'token_type']);

    // user exists in database
    $this->assertDatabaseHas('users', ['email' => 'api-test@example.com']);
});
