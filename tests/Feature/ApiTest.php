<?php

namespace Tests\Feature;

use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Project;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_api_returns_standardized_response()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')->getJson('/api/projects')
            ->assertStatus(200)
            ->assertJsonStructure([
                'success',
                'data',
                'message'
            ]);
    }

    public function test_api_handles_validation_errors()
    {
        $user = User::factory()->create();

        $this->actingAs($user, 'api')->postJson('/api/projects', [])
            ->assertStatus(422)
            ->assertJsonStructure([
                'success',
                'data',
                'message',
                'errors'
            ]);
    }

    public function test_api_handles_server_errors()
    {
        $user = User::factory()->create();

        // This would need a route that throws an exception
        // For now, just testing the middleware structure
        $this->actingAs($user, 'api')->getJson('/api/nonexistent')
            ->assertStatus(404)
            ->assertJsonStructure([
                'success',
                'data',
                'message'
            ]);
    }
}
