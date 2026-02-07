<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\ProjectRisk;

class ProjectRiskSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();

        foreach ($projects as $project) {
            ProjectRisk::create([
                'project_id' => $project->id,
                'title' => 'Budget Risk',
                'description' => 'Budget Overrun Risk due to market volatility',
                'impact' => 'medium',
                'probability' => 'low', 
                'status' => 'mitigated', 
                'mitigation_plan' => 'Regular budget reviews.',
            ]);
            
            ProjectRisk::create([
                'project_id' => $project->id,
                'title' => 'Timeline Delay',
                'description' => 'Possible delays in supply chain',
                'impact' => 'high',
                'probability' => 'medium', 
                'status' => 'open', 
                'mitigation_plan' => 'Vendor redundancy plan.',
            ]);
        }
    }
}
