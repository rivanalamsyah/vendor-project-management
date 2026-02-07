<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectMilestone;
use App\Models\User;

class ProjectMilestoneSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();

        foreach ($projects as $project) {
            // Use project manager or default first user as owner
            $ownerId = $project->project_manager_id ?? User::first()->id;

            ProjectMilestone::create([
                'project_id' => $project->id,
                'title' => 'Project Kickoff',
                'description' => 'Initial meeting and project planning completion.',
                'target_date' => $project->start_date->addDays(7),
                'status' => 'completed',
                'progress' => 100,
                'owner_id' => $ownerId,
            ]);

            ProjectMilestone::create([
                'project_id' => $project->id,
                'title' => 'Phase 1 Delivery',
                'description' => 'First functional release.',
                'target_date' => $project->start_date->addMonths(1),
                'status' => 'pending',
                'progress' => 0,
                'owner_id' => $ownerId,
            ]);
        }
    }
}
