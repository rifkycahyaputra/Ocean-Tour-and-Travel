<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('user', 'admin', 'it') NOT NULL DEFAULT 'user'");

            return;
        }

        if ($driver === 'sqlite') {
            Schema::table('users', function (Blueprint $table): void {
                $table->enum('role', ['user', 'admin', 'it'])->default('user')->change();
            });

            return;
        }

        if ($driver !== 'sqlite') {
            throw new RuntimeException('Adding the IT role is supported only for MySQL and SQLite.');
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('users')->where('role', 'it')->exists()) {
            throw new RuntimeException('Promote or remove IT accounts before rolling back the IT role migration.');
        }

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE `users` MODIFY `role` ENUM('user', 'admin') NOT NULL DEFAULT 'user'");
        } elseif (DB::getDriverName() === 'sqlite') {
            Schema::table('users', function (Blueprint $table): void {
                $table->enum('role', ['user', 'admin'])->default('user')->change();
            });
        }
    }
};
