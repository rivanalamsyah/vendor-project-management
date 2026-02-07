<?php

namespace Tests\Feature;

use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Invoice;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Project;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\Vendor;
use App\\Infrastructure\\Persistence\\Eloquent\\Models\\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_user_can_create_invoice()
    {
        $user = User::factory()->create();
        $user->assignRole('admin'); // Grant admin role

        $project = Project::factory()->create();
        $vendor = Vendor::factory()->create();

        $this->actingAs($user)->post('/invoices', [
            'project_id' => $project->id,
            'contract_id' => $project->contracts()->first()?->id ?? 1,
            'vendor_id' => $vendor->id,
            'invoice_number' => 'INV-1001',
            'title' => 'Test Invoice',
            'description' => 'Invoice description',
            'amount' => 1000.00,
            'currency' => 'USD',
            'due_date' => now()->addDays(30)->format('Y-m-d'),
            'payment_terms' => 'Net 30',
        ])->assertRedirect('/invoices');

        $this->assertDatabaseHas('invoices', ['invoice_number' => 'INV-1001']);
    }

    public function test_user_can_view_invoice()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $invoice = Invoice::factory()->create();

        $this->actingAs($user)->get('/invoices/' . $invoice->id)
            ->assertStatus(200)
            ->assertSee($invoice->invoice_number);
    }

    public function test_user_can_update_invoice()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $invoice = Invoice::factory()->create();

        $this->actingAs($user)->put('/invoices/' . $invoice->id, [
            'project_id' => $invoice->project_id,
            'contract_id' => $invoice->contract_id,
            'vendor_id' => $invoice->vendor_id,
            'invoice_number' => $invoice->invoice_number,
            'title' => 'Updated Invoice',
            'description' => $invoice->description,
            'amount' => $invoice->amount,
            'currency' => $invoice->currency,
            'due_date' => $invoice->due_date->format('Y-m-d'),
            'payment_terms' => $invoice->payment_terms,
        ])->assertRedirect('/invoices');

        $this->assertDatabaseHas('invoices', ['title' => 'Updated Invoice']);
    }

    public function test_user_can_delete_invoice()
    {
        $user = User::factory()->create();
        $user->assignRole('admin');

        $invoice = Invoice::factory()->create();

        $this->actingAs($user)->delete('/invoices/' . $invoice->id)
            ->assertRedirect('/invoices');

        $this->assertDatabaseMissing('invoices', ['id' => $invoice->id]);
    }
}
