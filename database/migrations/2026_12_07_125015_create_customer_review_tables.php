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
        Schema::table('customers', function (Blueprint $table): void {
            $table->string('email', 180)->nullable()->change();
        });

        Schema::create('customer_review_links', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('tour_id')->constrained()->cascadeOnDelete();
            $table->char('token_hash', 64)->unique();
            $table->timestamp('used_at')->nullable();
            $table->timestamps();
            $table->index(['tour_id', 'used_at']);
        });

        Schema::create('review_media', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->string('type', 12);
            $table->string('path', 500);
            $table->string('thumbnail_path', 500)->nullable();
            $table->string('mime_type', 100);
            $table->unsignedBigInteger('file_size_bytes');
            $table->unsignedSmallInteger('duration_seconds')->nullable();
            $table->unsignedTinyInteger('sort_order')->default(0);
            $table->timestamps();
            $table->index(['review_id', 'type']);
        });

        Schema::create('review_helpful_votes', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('review_id')->constrained()->cascadeOnDelete();
            $table->char('voter_hash', 64);
            $table->timestamp('created_at')->useCurrent();
            $table->unique(['review_id', 'voter_hash']);
        });

        Schema::table('reviews', function (Blueprint $table): void {
            $table->foreignId('customer_review_link_id')->nullable()->unique()
                ->constrained('customer_review_links')->nullOnDelete();
            $table->timestamp('publication_consent_at')->nullable();
            $table->timestamp('admin_seen_at')->nullable()->index();
        });

        DB::table('reviews')->whereNull('admin_seen_at')->update(['admin_seen_at' => DB::raw('created_at')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('reviews')->whereNotNull('customer_review_link_id')->exists()
            || DB::table('review_media')->exists()
            || DB::table('review_helpful_votes')->exists()
            || DB::table('customer_review_links')->exists()) {
            throw new RuntimeException('Customer review link data exists. Export or clear it intentionally before rolling back this migration.');
        }

        if (DB::table('customers')->whereNull('email')->exists()) {
            throw new RuntimeException('Customers without email exist. Restore customer emails before rolling back this migration.');
        }

        Schema::table('reviews', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('customer_review_link_id');
            $table->dropColumn(['publication_consent_at', 'admin_seen_at']);
        });
        Schema::dropIfExists('review_helpful_votes');
        Schema::dropIfExists('review_media');
        Schema::dropIfExists('customer_review_links');

        Schema::table('customers', function (Blueprint $table): void {
            $table->string('email', 180)->nullable(false)->change();
        });
    }
};
