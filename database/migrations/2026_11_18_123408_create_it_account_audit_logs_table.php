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
        Schema::create('it_account_audit_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('actor_user_id')->index();
            $table->string('actor_name');
            $table->string('actor_email');
            $table->unsignedBigInteger('target_user_id')->index();
            $table->string('target_name');
            $table->string('target_email');
            $table->string('action', 64)->index();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('it_account_audit_logs') && DB::table('it_account_audit_logs')->exists()) {
            throw new RuntimeException('Export or intentionally archive IT account audit logs before rolling back this migration.');
        }

        Schema::dropIfExists('it_account_audit_logs');
    }
};
