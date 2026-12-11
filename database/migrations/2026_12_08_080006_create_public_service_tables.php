<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('code', 40)->unique();
            $table->string('category', 80)->default('Administrasi Kependudukan');
            $table->text('summary')->nullable();
            $table->text('sop_description')->nullable();
            $table->string('official_fee', 100)->default('Gratis (Rp 0)');
            $table->string('estimated_duration', 100)->default('1-2 Hari Kerja');
            $table->string('icon_name', 60)->default('FileText');
            $table->boolean('is_online_enabled')->default(true);
            $table->boolean('is_active')->default(true);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('service_requirements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('requirement_name');
            $table->text('notes')->nullable();
            $table->boolean('is_mandatory')->default(true);
            $table->boolean('requires_file_upload')->default(false);
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('service_procedures', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('step_number');
            $table->string('title');
            $table->text('description')->nullable();
            $table->string('actor', 80)->nullable();
            $table->timestamps();
        });

        Schema::create('service_templates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('template_name');
            $table->string('letter_number_format')->nullable();
            $table->longText('html_template');
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        Schema::create('service_requests', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_id')->constrained()->cascadeOnDelete();
            $table->string('registration_number', 50)->unique();
            $table->string('tracking_pin_hash');
            $table->string('applicant_name');
            $table->text('applicant_nik_encrypted');
            $table->text('applicant_phone_encrypted');
            $table->string('applicant_email')->nullable();
            $table->text('applicant_address');
            $table->json('form_payload')->nullable();
            $table->text('purpose')->nullable();
            $table->enum('status', [
                'menunggu',
                'diverifikasi',
                'perlu_perbaikan',
                'diproses',
                'disetujui',
                'selesai',
                'ditolak',
            ])->default('menunggu');
            $table->text('operator_notes')->nullable();
            $table->string('official_letter_number', 100)->nullable();
            $table->string('generated_letter_path')->nullable();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('verified_at')->nullable();
            $table->timestamp('approved_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['status', 'created_at']);
        });

        Schema::create('service_request_files', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
            $table->string('document_label');
            $table->string('original_filename');
            $table->string('storage_disk', 30)->default('private');
            $table->string('file_path');
            $table->string('mime_type', 100)->nullable();
            $table->unsignedBigInteger('file_size')->default(0);
            $table->timestamps();
        });

        Schema::create('service_status_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('service_request_id')->constrained()->cascadeOnDelete();
            $table->string('status', 40);
            $table->text('note')->nullable();
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('changed_at');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('service_status_histories');
        Schema::dropIfExists('service_request_files');
        Schema::dropIfExists('service_requests');
        Schema::dropIfExists('service_templates');
        Schema::dropIfExists('service_procedures');
        Schema::dropIfExists('service_requirements');
        Schema::dropIfExists('services');
    }
};
