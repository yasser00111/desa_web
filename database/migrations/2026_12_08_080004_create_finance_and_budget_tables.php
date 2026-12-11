<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('budget_funding_sources', function (Blueprint $table) {
            $table->id();
            $table->string('code', 30)->unique();
            $table->string('name');
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('budgets', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('fiscal_year')->unique();
            $table->string('title');
            $table->string('regulation_number', 100)->nullable();
            $table->date('approved_at')->nullable();
            $table->text('summary')->nullable();
            $table->enum('status', ['draft', 'approved', 'revised', 'final'])->default('approved');
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('budget_categories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained()->cascadeOnDelete();
            $table->enum('type', ['pendapatan', 'belanja', 'pembiayaan']);
            $table->string('code', 30);
            $table->string('name');
            $table->string('sector', 80)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();

            $table->index(['budget_id', 'type']);
        });

        Schema::create('budget_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_category_id')->constrained()->cascadeOnDelete();
            $table->foreignId('budget_funding_source_id')->nullable()->constrained()->nullOnDelete();
            $table->string('program_code', 40)->nullable();
            $table->string('description');
            $table->decimal('budget_amount', 16, 2)->default(0);
            $table->text('notes')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('budget_realizations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_detail_id')->constrained()->cascadeOnDelete();
            $table->date('realization_date');
            $table->unsignedTinyInteger('quarter')->nullable();
            $table->decimal('amount', 16, 2)->default(0);
            $table->string('reference_number', 80)->nullable();
            $table->text('description')->nullable();
            $table->foreignId('recorded_by')->nullable()->constrained('users')->nullOnDelete();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index('realization_date');
        });

        Schema::create('budget_documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('budget_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('document_number', 100)->nullable();
            $table->date('document_date')->nullable();
            $table->string('file_path')->nullable();
            $table->text('description')->nullable();
            $table->unsignedInteger('download_count')->default(0);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('budget_documents');
        Schema::dropIfExists('budget_realizations');
        Schema::dropIfExists('budget_details');
        Schema::dropIfExists('budget_categories');
        Schema::dropIfExists('budgets');
        Schema::dropIfExists('budget_funding_sources');
    }
};
