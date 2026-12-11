<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('chatbot_knowledge', function (Blueprint $table) {
            $table->id();
            $table->string('topic');
            $table->string('category', 80);
            $table->text('keywords');
            $table->longText('answer');
            $table->string('source_reference')->nullable();
            $table->string('related_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('chatbot_faqs', function (Blueprint $table) {
            $table->id();
            $table->string('question');
            $table->text('answer');
            $table->string('category', 80)->default('Umum');
            $table->string('related_url')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('chatbot_conversations', function (Blueprint $table) {
            $table->id();
            $table->string('session_token', 80)->unique();
            $table->string('visitor_ip', 45)->nullable();
            $table->timestamp('started_at');
            $table->timestamp('last_message_at')->nullable();
            $table->timestamps();
        });

        Schema::create('chatbot_messages', function (Blueprint $table) {
            $table->id();
            $table->foreignId('chatbot_conversation_id')->constrained()->cascadeOnDelete();
            $table->enum('sender', ['user', 'assistant']);
            $table->longText('message');
            $table->json('references')->nullable();
            $table->boolean('matched_official_source')->default(true);
            $table->timestamps();
        });

        Schema::create('competition_aspects', function (Blueprint $table) {
            $table->id();
            $table->string('code', 20)->unique();
            $table->string('name');
            $table->unsignedTinyInteger('weight_percentage');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('competition_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_aspect_id')->constrained()->cascadeOnDelete();
            $table->string('code', 40)->unique();
            $table->string('name');
            $table->boolean('requires_external_verification')->default(false);
            $table->string('auto_check_key', 80)->nullable();
            $table->text('verification_guidance')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('competition_evaluations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('competition_indicator_id')->constrained()->cascadeOnDelete();
            $table->enum('status', ['belum_tersedia', 'belum_lengkap', 'lengkap', 'perlu_verifikasi'])->default('belum_tersedia');
            $table->text('evidence_notes')->nullable();
            $table->text('recommendation')->nullable();
            $table->boolean('external_verified')->default(false);
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('last_checked_at')->nullable();
            $table->timestamps();

            $table->unique('competition_indicator_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('competition_evaluations');
        Schema::dropIfExists('competition_indicators');
        Schema::dropIfExists('competition_aspects');
        Schema::dropIfExists('chatbot_messages');
        Schema::dropIfExists('chatbot_conversations');
        Schema::dropIfExists('chatbot_faqs');
        Schema::dropIfExists('chatbot_knowledge');
    }
};
