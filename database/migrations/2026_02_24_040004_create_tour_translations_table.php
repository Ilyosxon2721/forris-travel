<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_translations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->enum('locale', ['ru', 'uz', 'en']);
            $table->string('title');
            $table->text('description');
            $table->longText('itinerary')->nullable();
            $table->text('included')->nullable();
            $table->text('excluded')->nullable();
            $table->timestamps();

            $table->unique(['tour_id', 'locale']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tour_translations');
    }
};
