<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Rfq;
use App\Models\Project;
use App\Models\User;
use Carbon\Carbon;

class RfqSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();
        $admin = User::first(); // Assumed creator

        foreach ($projects as $project) {
            Rfq::create([
                'rfq_number' => 'RFQ-' . date('Y') . '-' . str_pad($project->id, 4, '0', STR_PAD_LEFT),
                'project_id' => $project->id,
                'title' => 'RFQ for ' . $project->name,
                'description' => 'Requesting supply/services for ' . $project->name,
                'status' => 'open',
                'deadline' => Carbon::now()->addDays(14),
                'created_by' => $admin ? $admin->id : 1,
            ]);
        }
    }
}
