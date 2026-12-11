<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('villages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code', 30)->nullable()->unique();
            $table->string('logo_path')->nullable();
            $table->string('district');
            $table->string('regency');
            $table->string('province');
            $table->string('country')->default('Indonesia');
            $table->text('office_address')->nullable();
            $table->string('postal_code', 15)->nullable();
            $table->string('email')->nullable();
            $table->string('phone', 40)->nullable();
            $table->string('whatsapp', 40)->nullable();
            $table->decimal('area_hectares', 12, 2)->nullable();
            $table->unsignedSmallInteger('hamlet_count')->default(0);
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->string('tagline')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('village_profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->string('hero_title');
            $table->string('hero_subtitle')->nullable();
            $table->text('hero_description')->nullable();
            $table->string('hero_image_path')->nullable();
            $table->string('head_name')->nullable();
            $table->string('head_title')->default('Kepala Desa Kamiri');
            $table->string('head_photo_path')->nullable();
            $table->longText('head_greeting')->nullable();
            $table->longText('about_summary')->nullable();
            $table->longText('geographic_condition')->nullable();
            $table->longText('demographic_summary')->nullable();
            $table->string('elevation_mdpl')->nullable();
            $table->string('climate_info')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('village_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->enum('category', ['sejarah', 'asal_usul'])->default('sejarah');
            $table->string('period_year', 80)->nullable();
            $table->longText('content');
            $table->string('photo_path')->nullable();
            $table->string('source')->nullable();
            $table->string('author')->nullable();
            $table->date('published_at')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('village_visions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->string('period', 60)->nullable();
            $table->text('vision_text');
            $table->text('elaboration')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('village_missions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->foreignId('village_vision_id')->nullable()->constrained()->nullOnDelete();
            $table->unsignedSmallInteger('sequence_number')->default(1);
            $table->string('title');
            $table->text('description')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('village_boundaries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->enum('direction', ['Utara', 'Selatan', 'Timur', 'Barat']);
            $table->string('adjacent_area');
            $table->text('notes')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->unique(['village_id', 'direction']);
        });

        Schema::create('village_officials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->foreignId('parent_id')->nullable()->constrained('village_officials')->nullOnDelete();
            $table->string('name');
            $table->string('position');
            $table->string('department', 100)->nullable();
            $table->string('nip_nik_internal', 50)->nullable();
            $table->boolean('show_nip_public')->default(false);
            $table->string('photo_path')->nullable();
            $table->string('term_period', 60)->nullable();
            $table->text('duties_description')->nullable();
            $table->unsignedSmallInteger('display_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['village_id', 'is_active', 'display_order']);
        });

        Schema::create('village_institutions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('short_name', 40)->nullable();
            $table->enum('type', ['BPD', 'LPMD', 'PKK', 'Karang Taruna', 'Posyandu', 'Linmas', 'Lainnya'])->default('Lainnya');
            $table->string('leader_name')->nullable();
            $table->unsignedInteger('member_count')->nullable();
            $table->text('description')->nullable();
            $table->text('tasks')->nullable();
            $table->string('decree_number', 100)->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('village_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year');
            $table->string('category', 60);
            $table->string('label');
            $table->decimal('value', 14, 2)->default(0);
            $table->string('unit', 40)->nullable();
            $table->string('source')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index(['year', 'category']);
        });

        Schema::create('population_statistics', function (Blueprint $table) {
            $table->id();
            $table->foreignId('village_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('year')->unique();
            $table->unsignedInteger('total_population')->default(0);
            $table->unsignedInteger('male_count')->default(0);
            $table->unsignedInteger('female_count')->default(0);
            $table->unsignedInteger('household_count')->default(0);
            $table->json('age_groups')->nullable();
            $table->json('education_levels')->nullable();
            $table->json('occupations')->nullable();
            $table->json('economic_conditions')->nullable();
            $table->json('health_indicators')->nullable();
            $table->string('source')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('population_statistics');
        Schema::dropIfExists('village_statistics');
        Schema::dropIfExists('village_institutions');
        Schema::dropIfExists('village_officials');
        Schema::dropIfExists('village_boundaries');
        Schema::dropIfExists('village_missions');
        Schema::dropIfExists('village_visions');
        Schema::dropIfExists('village_histories');
        Schema::dropIfExists('village_profiles');
        Schema::dropIfExists('villages');
    }
};
