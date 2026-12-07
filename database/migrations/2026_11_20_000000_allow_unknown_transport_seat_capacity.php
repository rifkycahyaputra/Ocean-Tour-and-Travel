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
            $table->unsignedSmallInteger('seat_capacity')->nullable()->change();
        });
    }

    public function down(): void
    {
        if (DB::table('transports')->whereNull('seat_capacity')->exists()) {
            throw new RuntimeException('Cannot make transport seat capacity required while unknown values exist.');
        }

        Schema::table('transports', function (Blueprint $table): void {
            $table->unsignedSmallInteger('seat_capacity')->nullable(false)->change();
        });
    }
};
