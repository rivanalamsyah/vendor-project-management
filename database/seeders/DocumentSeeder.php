<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\Vendor;
use App\Models\Contract;
use App\Models\ProjectDocument;
use App\Models\VendorDocument;
use App\Models\ContractDocument;
use App\Models\User;

class DocumentSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::first(); 
        
        // Project Documents
        $projects = Project::all();
        foreach ($projects as $project) {
            ProjectDocument::create([
                'project_id' => $project->id,
                'title' => 'Project Charter - ' . $project->name,
                'description' => 'Official project charter document.',
                'file_path' => 'projects/' . $project->id . '/charter.pdf',
                'file_type' => 'pdf',
                'file_size' => rand(1024, 5120),
                'uploaded_by' => $project->project_manager_id ?? $admin->id,
                'version' => 1,
                'is_public' => false,
            ]);
        }

        // Vendor Documents
        $vendors = Vendor::all();
        foreach ($vendors as $vendor) {
            VendorDocument::create([
                'vendor_id' => $vendor->id,
                'title' => 'Business License',
                'description' => 'Valid business operation license.',
                'file_path' => 'vendors/' . $vendor->id . '/license.pdf',
                'file_type' => 'pdf',
                'file_size' => rand(1024, 3072),
                'uploaded_by' => $admin->id,
                'is_verified' => true,
                'verification_notes' => 'Verified against government database.',
            ]);
        }

        // Contract Documents
        $contracts = Contract::all();
        foreach ($contracts as $contract) {
            ContractDocument::create([
                'contract_id' => $contract->id,
                'title' => 'Executed Contract',
                'description' => 'Final signed copy of the contract.',
                'file_path' => 'contracts/' . $contract->id . '/contract_signed.pdf',
                'file_type' => 'pdf',
                'file_size' => rand(2048, 10240),
                'uploaded_by' => $admin->id,
                'document_type' => 'contract_agreement',
                'version' => 1,
                'is_signed' => true,
                'signed_date' => now(),
            ]);
        }
    }
}
