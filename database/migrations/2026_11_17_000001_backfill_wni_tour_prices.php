<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('tours')
            ->select(['id', 'price', 'original_price', 'created_at', 'updated_at'])
            ->orderBy('id')
            ->chunk(500, function ($tours): void {
                $prices = $tours->map(fn (object $tour): array => [
                    'tour_id' => $tour->id,
                    'category' => 'wni',
                    'amount' => $tour->price,
                    'original_amount' => $tour->original_price,
                    'created_at' => $tour->created_at,
                    'updated_at' => $tour->updated_at,
                ])->all();

                DB::table('tour_prices')->insertOrIgnore($prices);
            });
    }

    public function down(): void
    {
        // The backfill is intentionally retained on rollback to avoid deleting or
        // overwriting prices that may have been edited after the migration ran.
    }
};
