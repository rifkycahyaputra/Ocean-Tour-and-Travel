<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tour_prices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->string('category', 10);
            $table->decimal('amount', 12, 2);
            $table->decimal('original_amount', 12, 2)->nullable();
            $table->timestamps();

            $table->unique(['tour_id', 'category']);
        });
    }

    public function down(): void
    {
        if (Schema::hasTable('tour_prices') && DB::table('tour_prices')->exists()) {
            throw new RuntimeException(
                'The tour_prices table contains data and was kept to prevent data loss. '
                .'Export or intentionally remove its records before rolling back this migration.'
            );
        }

        Schema::dropIfExists('tour_prices');
    }
};
