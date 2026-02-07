<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Invoice;
use App\Models\Contract;
use Carbon\Carbon;

class InvoiceSeeder extends Seeder
{
    public function run(): void
    {
        $contracts = Contract::with(['project', 'vendor'])->get();

        if ($contracts->isEmpty()) {
            return;
        }

        foreach ($contracts as $contract) {
            // Determine invoice count based on contract activity
            $invoiceCount = rand(3, 6);
            
            for ($i = 1; $i <= $invoiceCount; $i++) {
                // Determine status probabilistically to ensure data for all charts
                $rand = rand(1, 100);
                if ($rand <= 50) {
                    $status = 'paid';
                    $date = Carbon::now()->subMonths(rand(1, 6))->startOfMonth()->addDays(rand(1, 20)); // Spread over past months
                } elseif ($rand <= 80) {
                    $status = 'pending';
                    $date = Carbon::now()->subDays(rand(1, 15)); // Recent
                } else {
                    $status = 'overdue';
                    $date = Carbon::now()->subMonths(rand(1, 2)); // Older
                }

                // Amount variation
                $amount = ($contract->value / $invoiceCount) * (rand(90, 110) / 100);

                Invoice::create([
                    'project_id' => $contract->project_id,
                    'contract_id' => $contract->id,
                    'vendor_id' => $contract->vendor_id,
                    'invoice_number' => 'INV-' . date('Y') . '-' . str_pad($contract->id, 3, '0', STR_PAD_LEFT) . '-' . str_pad($i, 2, '0', STR_PAD_LEFT),
                    'title' => 'Tagihan Tahap ' . $i . ' - ' . $contract->project->name,
                    'description' => 'Pembayaran termin ke-' . $i . ' sesuai kontrak no. ' . $contract->contract_number,
                    'amount' => $amount,
                    'currency' => 'IDR',
                    'status' => $status,
                    'created_at' => $date,
                    'updated_at' => $date, // Assume updated same as created for simplicity
                    'due_date' => $status == 'overdue' ? $date->copy()->addDays(30) : Carbon::now()->addDays(30),
                    'payment_terms' => 'Net 30',
                    'notes' => 'Pembayaran via transfer bank BCA.',
                ]);
            }
        }
    }
}
