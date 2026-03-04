<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('visa_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->string('visa_type');
            $table->string('full_name');
            $table->string('phone', 20);
            $table->string('email');
            $table->date('travel_date')->nullable();
            $table->string('passport_number')->nullable();
            $table->enum('status', ['new', 'processing', 'approved', 'rejected'])->default('new');
            $table->text('notes')->nullable();
            $table->foreignId('manager_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('visa_requests');
    }
};
