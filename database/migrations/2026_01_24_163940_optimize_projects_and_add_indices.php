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
        Schema::table('projects', function (Blueprint $table) {
            // Optimization: Use unsignedTinyInteger for progress (0-100)
            $table->unsignedTinyInteger('progress')->default(0)->change();

            // Composite indexes for common filters
            $table->index(['status', 'category'], 'projects_status_category_index');
            $table->index(['priority', 'status'], 'projects_priority_status_index');
        });

        Schema::table('vendors', function (Blueprint $table) {
            // Optimization: Composite index for category and status
            $table->index(['category', 'status'], 'vendors_category_status_index');
        });

        Schema::table('contracts', function (Blueprint $table) {
            $table->index(['project_id', 'status'], 'contracts_project_status_index');
            $table->index(['vendor_id', 'status'], 'contracts_vendor_status_index');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->index(['project_id', 'status'], 'invoices_project_status_index');
            $table->index(['vendor_id', 'status'], 'invoices_vendor_status_index');
            $table->index(['contract_id', 'status'], 'invoices_contract_status_index');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('projects', function (Blueprint $table) {
            $table->integer('progress')->default(0)->change();
            $table->dropIndex('projects_status_category_index');
            $table->dropIndex('projects_priority_status_index');
        });

        Schema::table('vendors', function (Blueprint $table) {
            $table->dropIndex('vendors_category_status_index');
        });

        Schema::table('contracts', function (Blueprint $table) {
            $table->dropIndex('contracts_project_status_index');
            $table->dropIndex('contracts_vendor_status_index');
        });

        Schema::table('invoices', function (Blueprint $table) {
            $table->dropIndex('invoices_project_status_index');
            $table->dropIndex('invoices_vendor_status_index');
            $table->dropIndex('invoices_contract_status_index');
        });
    }
};
