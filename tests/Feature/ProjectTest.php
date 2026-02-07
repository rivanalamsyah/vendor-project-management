<?php

namespace Tests\Feature;

use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Project;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ProjectTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_project()
    {
        $user = User::factory()->create();
        $projectManager = User::factory()->create();

        $this->actingAs($user)->post('/projects', [
            'name' => 'Test Project',
            'description' => 'Test project description',
            'project_manager_id' => $projectManager->id,
            'budget' => 50000.00,
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'category' => 'IT',
            'notes' => 'Test notes',
        ])->assertRedirect('/projects');
    }

    public function test_user_can_view_project()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        $this->actingAs($user)->get('/projects/' . $project->id)
            ->assertStatus(200)
            ->assertSee($project->name);
    }

    public function test_user_can_update_project()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        $this->actingAs($user)->put('/projects/' . $project->id, [
            'name' => 'Updated Project',
            'description' => $project->description,
            'project_manager_id' => $project->project_manager_id,
            'budget' => $project->budget,
            'start_date' => $project->start_date,
            'end_date' => $project->end_date,
            'category' => $project->category,
            'notes' => $project->notes,
        ])->assertRedirect('/projects');
    }

    public function test_user_can_delete_project()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();

        $this->actingAs($user)->delete('/projects/' . $project->id)
            ->assertRedirect('/projects');
    }
}
