<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Add indexes to projects table
        Schema::table('projects', function (Blueprint $table) {
            if (!$this->indexExists('projects', 'projects_status_start_date_index')) {
                $table->index(['status', 'start_date']);
            }
            if (!$this->indexExists('projects', 'projects_project_manager_id_index')) {
                $table->index('project_manager_id');
            }
            if (!$this->indexExists('projects', 'projects_category_index')) {
                $table->index('category');
            }
        });

        // Add indexes to contracts table
        Schema::table('contracts', function (Blueprint $table) {
            if (!$this->indexExists('contracts', 'contracts_status_start_date_index')) {
                $table->index(['status', 'start_date']);
            }
            if (!$this->indexExists('contracts', 'contracts_project_id_index')) {
                $table->index('project_id');
            }
            if (!$this->indexExists('contracts', 'contracts_vendor_id_index')) {
                $table->index('vendor_id');
            }
            if (!$this->indexExists('contracts', 'contracts_contract_number_index')) {
                $table->index('contract_number');
            }
        });

        // Add indexes to invoices table
        Schema::table('invoices', function (Blueprint $table) {
            if (!$this->indexExists('invoices', 'invoices_status_due_date_index')) {
                $table->index(['status', 'due_date']);
            }
            if (!$this->indexExists('invoices', 'invoices_contract_id_index')) {
                $table->index('contract_id');
            }
            if (!$this->indexExists('invoices', 'invoices_invoice_number_index')) {
                $table->index('invoice_number');
            }
        });
    }

    private function indexExists($table, $indexName)
    {
        return Schema::hasIndex($table, $indexName);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Drop indexes from projects table
        Schema::table('projects', function (Blueprint $table) {
            $table->dropIndex(['status', 'start_date']);
            $table->dropIndex(['project_manager_id']);
            $table->dropIndex(['category']);
        });

        // Drop indexes from contracts table
        Schema::table('contracts', function (Blueprint $table) {
            $table->dropIndex(['status', 'start_date']);
            $table->dropIndex(['project_id']);
            $table->dropIndex(['vendor_id']);
            $table->dropIndex(['contract_number']);
        });

        // Drop indexes from invoices table
        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex(['status', 'due_date']);
            $table->dropIndex(['contract_id']);
            $table->dropIndex(['invoice_number']);
        });
    }
};
