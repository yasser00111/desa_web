<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('planning_documents', function (Blueprint $table) {
            $table->id();
            $table->enum('document_type', [
                'RPJM_DESA',
                'RKP_DESA',
                'APBDES',
                'PERDES',
                'PERKADES',
                'LAPORAN_REALISASI',
                'DOKUMEN_MUSYAWARAH',
                'LAPORAN_KINERJA',
                'LAINNYA',
            ]);
            $table->string('title');
            $table->string('document_number', 100)->nullable();
            $table->unsignedSmallInteger('year');
            $table->date('published_date')->nullable();
            $table->text('description')->nullable();
            $table->string('file_path')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_published')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['document_type', 'year']);
        });

        Schema::create('development_projects', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('location');
            $table->string('funding_source');
            $table->decimal('budget_amount', 16, 2)->default(0);
            $table->unsignedSmallInteger('execution_year');
            $table->string('executor')->nullable();
            $table->string('work_target')->nullable();
            $table->unsignedTinyInteger('progress_percentage')->default(0);
            $table->enum('status', ['direncanakan', 'berjalan', 'selesai', 'ditunda'])->default('berjalan');
            $table->text('description')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['execution_year', 'status']);
        });

        Schema::create('development_progress', function (Blueprint $table) {
            $table->id();
            $table->foreignId('development_project_id')->constrained()->cascadeOnDelete();
            $table->date('report_date');
            $table->unsignedTinyInteger('physical_percentage')->default(0);
            $table->unsignedTinyInteger('financial_percentage')->default(0);
            $table->text('notes')->nullable();
            $table->foreignId('reported_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('development_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('development_project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('file_path');
            $table->timestamps();
        });

        Schema::create('development_photos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('development_project_id')->constrained()->cascadeOnDelete();
            $table->enum('stage', ['before', 'progress', 'after'])->default('progress');
            $table->string('image_path');
            $table->string('caption')->nullable();
            $table->date('taken_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('development_photos');
        Schema::dropIfExists('development_documents');
        Schema::dropIfExists('development_progress');
        Schema::dropIfExists('development_projects');
        Schema::dropIfExists('planning_documents');
    }
};
