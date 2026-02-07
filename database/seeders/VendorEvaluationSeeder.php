<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Contract;
use App\Models\VendorEvaluation;
use App\Models\User;

class VendorEvaluationSeeder extends Seeder
{
    public function run(): void
    {
        $contracts = Contract::all();
        $admin = User::first();

        foreach ($contracts as $contract) {
            VendorEvaluation::create([
                'project_id' => $contract->project_id,
                'vendor_id' => $contract->vendor_id,
                'contract_id' => $contract->id,
                'evaluator_id' => $admin ? $admin->id : 1,
                'rating' => 4.5,
                'criteria' => ['quality' => 5, 'delivery' => 4],
                'comments' => 'Good performance.',
                'recommendation' => 'recommend',
                'evaluation_date' => now(),
                'status' => 'approved',
            ]);
        }
    }
}
