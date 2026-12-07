<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('transports', function (Blueprint $table): void {
            $table->decimal('price_usd', 12, 2)->nullable()->after('price_per_day');
        });
    }

    public function down(): void
    {
        if (DB::table('transports')->whereNotNull('price_usd')->exists()) {
            throw new RuntimeException('Cannot remove manual USD prices while transport USD prices are set.');
        }

        Schema::table('transports', function (Blueprint $table): void {
            $table->dropColumn('price_usd');
        });
    }
};
