<?php

namespace Tests\Feature;

use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Contract;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Project;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\User;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Vendor;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ContractTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_contract()
    {
        $user = User::factory()->create();
        $project = Project::factory()->create();
        $vendor = Vendor::factory()->create();

        $this->actingAs($user)->post('/contracts', [
            'project_id' => $project->id,
            'vendor_id' => $vendor->id,
            'contract_number' => 'CON-001',
            'title' => 'Test Contract',
            'description' => 'Test contract description',
            'start_date' => '2024-01-01',
            'end_date' => '2024-12-31',
            'value' => 10000.00,
            'terms' => 'Test terms',
            'conditions' => 'Test conditions',
            'payment_terms' => 'Net 30',
            'delivery_terms' => 'Standard delivery',
            'scope_of_work' => json_encode(['task1', 'task2']),
            'milestones' => json_encode(['milestone1', 'milestone2']),
            'documents' => json_encode(['doc1.pdf']),
            'notes' => 'Test notes',
        ])->assertRedirect('/contracts');
    }

    public function test_user_can_view_contract()
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create();

        $this->actingAs($user)->get('/contracts/' . $contract->id)
            ->assertStatus(200)
            ->assertSee($contract->title);
    }

    public function test_user_can_update_contract()
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create();

        $this->actingAs($user)->put('/contracts/' . $contract->id, [
            'project_id' => $contract->project_id,
            'vendor_id' => $contract->vendor_id,
            'contract_number' => 'CON-002',
            'title' => 'Updated Contract',
            'description' => $contract->description,
            'start_date' => $contract->start_date,
            'end_date' => $contract->end_date,
            'value' => $contract->value,
            'terms' => $contract->terms,
            'conditions' => $contract->conditions,
            'payment_terms' => $contract->payment_terms,
            'delivery_terms' => $contract->delivery_terms,
            'scope_of_work' => $contract->scope_of_work,
            'milestones' => $contract->milestones,
            'documents' => $contract->documents,
            'notes' => $contract->notes,
        ])->assertRedirect('/contracts');
    }

    public function test_user_can_delete_contract()
    {
        $user = User::factory()->create();
        $contract = Contract::factory()->create();

        $this->actingAs($user)->delete('/contracts/' . $contract->id)
            ->assertRedirect('/contracts');
    }
}
