<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        $prefix = config('feature-voting.tables.prefix', '');

        Schema::create($prefix.'feature_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title', 160);
            $table->string('slug')->unique();
            $table->text('description');
            $table->string('status', 32)->default('under_review')->index();
            $table->unsignedInteger('votes_count')->default(0);
            $table->unsignedInteger('comments_count')->default(0);
            $table->text('admin_response')->nullable();
            $table->timestamp('admin_responded_at')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'votes_count']);
            $table->index('created_at');
        });

        Schema::create($prefix.'feature_request_votes', function (Blueprint $table) use ($prefix) {
            $table->id();
            $table->foreignId('feature_request_id')
                ->constrained($prefix.'feature_requests')
                ->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->timestamps();

            $table->unique(['feature_request_id', 'user_id'], 'feature_votes_unique');
        });

        Schema::create($prefix.'feature_request_comments', function (Blueprint $table) use ($prefix) {
            $table->id();
            $table->foreignId('feature_request_id')
                ->constrained($prefix.'feature_requests')
                ->cascadeOnDelete();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->boolean('is_admin_response')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('feature_request_id');
        });
    }

    public function down(): void
    {
        $prefix = config('feature-voting.tables.prefix', '');

        Schema::dropIfExists($prefix.'feature_request_comments');
        Schema::dropIfExists($prefix.'feature_request_votes');
        Schema::dropIfExists($prefix.'feature_requests');
    }
};
