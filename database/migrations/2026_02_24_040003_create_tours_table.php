<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->foreignId('country_id')->constrained()->cascadeOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('price_from', 10, 2);
            $table->decimal('price_to', 10, 2)->nullable();
            $table->unsignedInteger('duration_nights');
            $table->enum('tour_type', ['beach', 'excursion', 'ski', 'medical', 'adventure', 'honeymoon']);
            $table->enum('meal_type', ['ai', 'uai', 'bb', 'hb', 'fb', 'ro']);
            $table->unsignedTinyInteger('stars');
            $table->boolean('is_hot')->default(false);
            $table->boolean('is_featured')->default(false);
            $table->enum('status', ['draft', 'active', 'inactive', 'sold_out'])->default('draft');
            $table->unsignedInteger('views')->default(0);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
