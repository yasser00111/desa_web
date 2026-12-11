<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('village_indexes', function (Blueprint $table) {
            $table->id();
            $table->unsignedSmallInteger('year');
            $table->string('index_type', 60)->default('IDM');
            $table->decimal('score', 6, 4)->default(0);
            $table->string('status_label', 60);
            $table->decimal('iks_score', 6, 4)->nullable();
            $table->decimal('ike_score', 6, 4)->nullable();
            $table->decimal('ikl_score', 6, 4)->nullable();
            $table->text('notes')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->unique(['year', 'index_type']);
        });

        Schema::create('village_index_indicators', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_index_id')->constrained('village_indexes')->cascadeOnDelete();
            $table->string('dimension', 60);
            $table->string('indicator_name');
            $table->decimal('score', 6, 2)->default(0);
            $table->decimal('max_score', 6, 2)->default(5);
            $table->text('description')->nullable();
            $table->timestamps();
        });

        Schema::create('village_data_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('module_group', 60);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('village_data_records', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_data_category_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->string('title');
            $table->string('metric_key', 100);
            $table->decimal('metric_value', 14, 2)->default(0);
            $table->string('unit', 40)->nullable();
            $table->json('metadata')->nullable();
            $table->string('source')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index(['year', 'metric_key']);
        });

        Schema::create('village_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 40)->nullable();
            $table->enum('group_type', ['Dusun', 'RW', 'RT', 'Kelompok Masyarakat'])->default('Dusun');
            $table->string('leader_name')->nullable();
            $table->unsignedInteger('household_count')->nullable();
            $table->unsignedInteger('population_count')->nullable();
            $table->text('description')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('village_groups');
        Schema::dropIfExists('village_data_records');
        Schema::dropIfExists('village_data_categories');
        Schema::dropIfExists('village_index_indicators');
        Schema::dropIfExists('village_indexes');
    }
};
