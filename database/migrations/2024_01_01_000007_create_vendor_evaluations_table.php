<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendor_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained('projects');
            $table->foreignId('vendor_id')->constrained('vendors');
            $table->foreignId('contract_id')->constrained('contracts');
            $table->foreignId('evaluator_id')->constrained('users');
            $table->decimal('rating', 2, 1);
            $table->json('criteria');
            $table->text('comments');
            $table->string('recommendation')->default('conditional');
            $table->date('evaluation_date');
            $table->string('status')->default('draft');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendor_evaluations');
    }
};