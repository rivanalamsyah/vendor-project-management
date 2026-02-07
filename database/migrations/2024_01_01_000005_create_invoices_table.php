<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->foreignId('contract_id')->constrained('contracts');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->string('invoice_number')->unique();
            $table->string('title');
            $table->text('description');
            $table->decimal('amount', 15, 2);
            $table->string('currency')->default('USD');
            $table->date('due_date');
            $table->string('status')->default('pending');
            $table->text('payment_terms');
            $table->text('notes')->nullable();
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('paid_at')->nullable();
            $table->string('payment_method')->nullable();
            $table->string('transaction_id')->nullable();
            $table->string('receipt_number')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};