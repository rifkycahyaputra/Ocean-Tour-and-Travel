<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tour_prices', function (Blueprint $table): void {
            $table->decimal('amount', 12, 2)->nullable()->change();
            $table->decimal('amount_usd', 12, 2)->nullable();
            $table->decimal('original_amount_usd', 12, 2)->nullable();
        });

        Schema::table('tours', function (Blueprint $table): void {
            $table->string('name_en', 200)->nullable();
            $table->string('short_description_en', 500)->nullable();
            $table->text('description_en')->nullable();
            $table->string('duration_en', 50)->nullable();
            $table->string('badge_en', 50)->nullable();
            $table->string('includes_en', 500)->nullable();
            $table->string('excludes', 500)->nullable();
            $table->string('excludes_en', 500)->nullable();
        });

        Schema::table('tour_itineraries', function (Blueprint $table): void {
            $table->string('title_en', 200)->nullable();
            $table->text('description_en')->nullable();
        });

        Schema::table('tour_galleries', function (Blueprint $table): void {
            $table->string('caption_en', 200)->nullable();
        });
    }

    public function down(): void
    {
        if (DB::table('tour_prices')->whereNotNull('amount_usd')->orWhereNotNull('original_amount_usd')->exists()) {
            throw new RuntimeException('USD tour prices exist. Export or clear them intentionally before rolling back this migration.');
        }

        foreach ([
            'tours' => ['name_en', 'short_description_en', 'description_en', 'duration_en', 'badge_en', 'includes_en', 'excludes', 'excludes_en'],
            'tour_itineraries' => ['title_en', 'description_en'],
            'tour_galleries' => ['caption_en'],
        ] as $table => $columns) {
            foreach ($columns as $column) {
                if (DB::table($table)->whereNotNull($column)->exists()) {
                    throw new RuntimeException("English content exists in {$table}.{$column}. Export or clear it intentionally before rolling back this migration.");
                }
            }
        }

        if (DB::table('tour_prices')->whereNull('amount')->exists()) {
            throw new RuntimeException('A tour price has no IDR amount. Restore IDR amounts before rolling back this migration.');
        }

        Schema::table('tour_galleries', function (Blueprint $table): void {
            $table->dropColumn('caption_en');
        });

        Schema::table('tour_itineraries', function (Blueprint $table): void {
            $table->dropColumn(['title_en', 'description_en']);
        });

        Schema::table('tours', function (Blueprint $table): void {
            $table->dropColumn([
                'name_en', 'short_description_en', 'description_en', 'duration_en',
                'badge_en', 'includes_en', 'excludes', 'excludes_en',
            ]);
        });

        Schema::table('tour_prices', function (Blueprint $table): void {
            $table->dropColumn(['amount_usd', 'original_amount_usd']);
            $table->decimal('amount', 12, 2)->nullable(false)->change();
        });
    }
};
