<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('devices', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('device_uuid')->unique();
            $table->string('platform');
            $table->timestamp('last_login_at')->nullable();
            $table->timestamps();
        });

        Schema::create('live_sessions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title')->nullable();
            $table->enum('source_type', ['douyin', 'xiaohongshu', 'youtube', 'tiktok'])->default('douyin');
            $table->string('status')->default('started');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('ended_at')->nullable();
            $table->timestamps();
        });

        Schema::create('transcripts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('session_id')->constrained('live_sessions')->cascadeOnDelete();
            $table->decimal('start_time', 10, 3)->nullable();
            $table->decimal('end_time', 10, 3)->nullable();
            $table->text('zh_text');
            $table->text('vi_text')->nullable();
            $table->decimal('confidence', 5, 4)->nullable();
            $table->timestamps();
        });

        Schema::create('vocabulary', function (Blueprint $table): void {
            $table->id();
            $table->string('word')->unique();
            $table->string('pinyin')->nullable();
            $table->text('meaning')->nullable();
            $table->unsignedTinyInteger('hsk_level')->nullable();
            $table->unsignedInteger('frequency')->default(0);
            $table->timestamps();
        });

        Schema::create('user_vocabularies', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('vocabulary_id')->constrained('vocabulary')->cascadeOnDelete();
            $table->unsignedTinyInteger('mastery_level')->default(0);
            $table->unsignedInteger('review_count')->default(0);
            $table->timestamp('next_review_at')->nullable();
            $table->timestamps();
        });

        Schema::create('flashcards', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('word');
            $table->text('meaning')->nullable();
            $table->text('example')->nullable();
            $table->string('audio_url')->nullable();
            $table->timestamps();
        });

        Schema::create('ai_jobs', function (Blueprint $table): void {
            $table->id();
            $table->string('type');
            $table->string('status')->default('pending');
            $table->json('payload')->nullable();
            $table->json('result')->nullable();
            $table->timestamps();
        });

        Schema::create('subscriptions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('plan');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('expired_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('subscriptions');
        Schema::dropIfExists('ai_jobs');
        Schema::dropIfExists('flashcards');
        Schema::dropIfExists('user_vocabularies');
        Schema::dropIfExists('vocabulary');
        Schema::dropIfExists('transcripts');
        Schema::dropIfExists('live_sessions');
        Schema::dropIfExists('devices');
    }
};
