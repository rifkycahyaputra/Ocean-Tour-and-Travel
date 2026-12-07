<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transports', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->string('category', 32)->index();
            $table->unsignedSmallInteger('seat_capacity');
            $table->decimal('price_per_day', 12, 2);
            $table->string('image', 500);
            $table->json('description')->nullable();
            $table->json('features')->nullable();
            $table->string('badge', 32)->nullable();
            $table->boolean('is_active')->default(false);
            $table->unsignedInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['is_active', 'sort_order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transports');
    }
};
