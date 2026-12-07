<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tours', function (Blueprint $table) {
            $table->id();  // This creates BIGINT UNSIGNED auto-increment
            // OR
            // $table->unsignedBigInteger('id')->autoIncrement();

            $table->string('name', 200);
            $table->string('slug', 220)->unique();
            $table->enum('destination', ['bali', 'lombok', 'gili']);
            $table->string('short_description', 500);
            $table->text('description')->nullable();
            $table->string('image_url', 500);
            $table->string('duration', 50)->comment('e.g. 1 Day, 3D2N');
            $table->decimal('price', 12, 2);
            $table->decimal('original_price', 12, 2)->nullable()->comment('Harga coret jika ada diskon');
            $table->tinyInteger('max_pax')->default(10);
            $table->string('badge', 50)->nullable()->comment('e.g. Most Popular, New, Best Deal');
            $table->string('includes', 500)->comment('Comma-separated: Hotel,Makan,Guide');
            $table->decimal('rating', 2, 1)->default(5.0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index('destination', 'idx_destination');
            $table->index('is_active', 'idx_is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tours');
    }
};
