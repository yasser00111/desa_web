<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('citizen_aspirations', function (Blueprint $table) {
            $table->id();
            $table->string('sender_name');
            $table->string('hamlet')->nullable();
            $table->text('contact_encrypted')->nullable();
            $table->enum('type', ['aspirasi', 'usulan_pembangunan'])->default('aspirasi');
            $table->string('title');
            $table->text('content');
            $table->string('proposed_location')->nullable();
            $table->enum('moderation_status', ['pending', 'approved', 'rejected'])->default('pending');
            $table->text('admin_response')->nullable();
            $table->foreignId('moderated_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('moderated_at')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index('moderation_status');
        });

        Schema::create('public_surveys', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('survey_type', ['survei', 'polling'])->default('survei');
            $table->text('description')->nullable();
            $table->date('start_date')->nullable();
            $table->date('end_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('survey_questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('public_survey_id')->constrained()->cascadeOnDelete();
            $table->string('question_text');
            $table->enum('question_type', ['choice', 'rating', 'text'])->default('choice');
            $table->json('options')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('survey_answers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('survey_question_id')->constrained()->cascadeOnDelete();
            $table->string('respondent_token', 80);
            $table->text('answer_value');
            $table->timestamps();

            $table->index(['survey_question_id', 'respondent_token']);
        });

        Schema::create('village_meetings', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('slug')->unique();
            $table->date('meeting_date');
            $table->time('start_time')->nullable();
            $table->string('location');
            $table->text('agenda_summary')->nullable();
            $table->longText('result_summary')->nullable();
            $table->enum('status', ['terjadwal', 'selesai', 'dibatalkan'])->default('terjadwal');
            $table->boolean('registration_open')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('meeting_participants', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_meeting_id')->constrained()->cascadeOnDelete();
            $table->string('participant_name');
            $table->string('hamlet')->nullable();
            $table->string('institution_or_role')->nullable();
            $table->text('contact_encrypted')->nullable();
            $table->enum('attendance_status', ['terdaftar', 'hadir', 'batal'])->default('terdaftar');
            $table->timestamps();
        });

        Schema::create('meeting_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_meeting_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meeting_documents');
        Schema::dropIfExists('meeting_participants');
        Schema::dropIfExists('village_meetings');
        Schema::dropIfExists('survey_answers');
        Schema::dropIfExists('survey_questions');
        Schema::dropIfExists('public_surveys');
        Schema::dropIfExists('citizen_aspirations');
    }
};
