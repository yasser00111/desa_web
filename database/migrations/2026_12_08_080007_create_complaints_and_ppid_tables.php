<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('complaints', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_number', 50)->unique();
            $table->string('tracking_pin_hash');
            $table->string('category', 80);
            $table->string('title');
            $table->text('description');
            $table->string('location')->nullable();
            $table->string('evidence_file_path')->nullable();
            $table->string('evidence_disk', 30)->default('private');
            $table->string('reporter_name')->nullable();
            $table->text('reporter_contact_encrypted')->nullable();
            $table->boolean('is_anonymous')->default(false);
            $table->enum('status', ['diterima', 'diverifikasi', 'ditindaklanjuti', 'selesai', 'ditolak'])->default('diterima');
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'category']);
        });

        Schema::create('complaint_responses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('complaint_id')->constrained()->cascadeOnDelete();
            $table->foreignId('responder_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('status_snapshot', 40);
            $table->text('response_text');
            $table->boolean('is_public_to_reporter')->default(true);
            $table->timestamp('responded_at');
            $table->timestamps();
        });

        Schema::create('public_information_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('classification', ['berkala', 'serta_merta', 'setiap_saat', 'dikecualikan'])->default('berkala');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('ppid_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('public_information_category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('document_number', 100)->nullable();
            $table->unsignedSmallInteger('year');
            $table->date('published_at')->nullable();
            $table->text('summary')->nullable();
            $table->string('responsible_unit')->default('PPID Desa Kamiri');
            $table->string('file_path')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_published')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ppid_requests', function (Blueprint $table) {
            $table->id();
            $table->string('request_number', 50)->unique();
            $table->string('tracking_pin_hash');
            $table->enum('request_type', ['permohonan', 'keberatan'])->default('permohonan');
            $table->string('applicant_name');
            $table->text('applicant_contact_encrypted');
            $table->string('applicant_email')->nullable();
            $table->text('information_requested');
            $table->text('purpose');
            $table->string('delivery_method', 60)->default('Softcopy / Unduhan');
            $table->enum('status', ['menunggu', 'diproses', 'selesai', 'ditolak'])->default('menunggu');
            $table->text('decision_notes')->nullable();
            $table->string('response_file_path')->nullable();
            $table->foreignId('handled_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('ppid_request_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ppid_request_id')->constrained()->cascadeOnDelete();
            $table->string('status', 40);
            $table->text('note')->nullable();
            $table->foreignId('actor_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('recorded_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ppid_request_histories');
        Schema::dropIfExists('ppid_requests');
        Schema::dropIfExists('ppid_documents');
        Schema::dropIfExists('public_information_categories');
        Schema::dropIfExists('complaint_responses');
        Schema::dropIfExists('complaints');
    }
};
