<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contracts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->string('contract_number')->unique();
            $table->string('title');
            $table->text('description');
            $table->date('start_date');
            $table->date('end_date');
            $table->decimal('value', 15, 2);
            $table->string('status')->default('draft');
            $table->text('terms');
            $table->text('conditions');
            $table->text('payment_terms');
            $table->text('delivery_terms');
            $table->json('scope_of_work');
            $table->json('milestones');
            $table->json('documents');
            $table->foreignId('approved_by')->nullable()->constrained('users');
            $table->date('signed_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('contracts');
    }
};