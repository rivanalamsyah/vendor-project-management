<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contract;
use App\Models\Project;
use App\Models\Vendor;
use Carbon\Carbon;

class ContractSeeder extends Seeder
{
    public function run(): void
    {
        $projects = Project::all();
        $vendors = Vendor::all();

        if ($projects->isEmpty() || $vendors->isEmpty()) {
            return;
        }

        foreach ($projects as $project) {
            // Assign random vendor
            $vendor = $vendors->random();

            Contract::create([
                'project_id' => $project->id,
                'vendor_id' => $vendor->id,
                'contract_number' => 'CTR-' . date('Y') . '-' . str_pad($project->id, 4, '0', STR_PAD_LEFT),
                'title' => 'Contract for ' . $project->name,
                'description' => 'Formal agreement for services/goods for the project.',
                'value' => $project->budget * 0.8, // 80% of budget
                'start_date' => $project->start_date,
                'end_date' => $project->end_date,
                'status' => 'active',
                'terms' => 'Standard terms apply.',
                'conditions' => 'Standard conditions apply.',
                'payment_terms' => 'Net 30 days.',
                'delivery_terms' => 'FOB Destination.',
                'scope_of_work' => ['deliverable_1' => 'Initial Assessment', 'deliverable_2' => 'Final Implementation'],
                'milestones' => ['milestone_1' => 'Kickoff', 'milestone_2' => 'Closure'],
                'documents' => ['doc_1' => 'contract.pdf'],
                'approved_by' => 1, // Default admin
                'signed_date' => $project->start_date,
            ]);
        }
    }
}
