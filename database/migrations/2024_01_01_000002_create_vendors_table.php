<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vendors', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company_name');
            $table->string('email')->unique();
            $table->string('phone');
            $table->text('address');
            $table->string('website')->nullable();
            $table->string('tax_id')->nullable();
            $table->string('business_license')->nullable();
            $table->string('category');
            $table->string('specialization')->nullable();
            $table->decimal('rating', 2, 1)->default(0);
            $table->string('status')->default('active');
            $table->text('notes')->nullable();
            $table->string('contact_person');
            $table->string('contact_position');
            $table->string('contact_email');
            $table->string('contact_phone');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vendors');
    }
};