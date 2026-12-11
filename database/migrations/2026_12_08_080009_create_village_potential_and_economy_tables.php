<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('potential_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('sector', 60);
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('potentials', function (Blueprint $table) {
            $table->id();
            $table->foreignId('potential_category_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('summary')->nullable();
            $table->longText('description')->nullable();
            $table->string('location')->nullable();
            $table->string('image_path')->nullable();
            $table->string('unit_label', 60)->nullable();
            $table->string('production_note')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('umkms', function (Blueprint $table) {
            $table->id();
            $table->string('business_name');
            $table->string('slug')->unique();
            $table->string('owner_name');
            $table->string('category', 80);
            $table->string('logo_path')->nullable();
            $table->text('description')->nullable();
            $table->string('location')->nullable();
            $table->string('business_contact', 40)->nullable();
            $table->string('whatsapp_number', 40)->nullable();
            $table->boolean('contact_approved')->default(true);
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('umkm_products', function (Blueprint $table) {
            $table->id();
            $table->foreignId('umkm_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('commodity_category', 80)->nullable();
            $table->decimal('price', 14, 2)->nullable();
            $table->string('price_unit', 40)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->boolean('is_available')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('bumdes', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('legal_number', 120)->nullable();
            $table->string('director_name')->nullable();
            $table->unsignedSmallInteger('established_year')->nullable();
            $table->decimal('capital_amount', 16, 2)->nullable();
            $table->decimal('annual_revenue', 16, 2)->nullable();
            $table->decimal('pad_contribution', 16, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('logo_path')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('bumdes_units', function (Blueprint $table) {
            $table->id();
            $table->foreignId('bumdes_id')->constrained('bumdes')->cascadeOnDelete();
            $table->string('unit_name');
            $table->string('sector', 80);
            $table->string('manager_name')->nullable();
            $table->text('description')->nullable();
            $table->enum('status', ['aktif', 'pengembangan', 'nonaktif'])->default('aktif');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('agriculture_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('sector', ['Pertanian', 'Perkebunan', 'Peternakan', 'Perikanan'])->default('Pertanian');
            $table->string('leader_name')->nullable();
            $table->string('hamlet')->nullable();
            $table->unsignedInteger('member_count')->nullable();
            $table->text('focus_commodity')->nullable();
            $table->text('empowerment_program')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('agriculture_commodities', function (Blueprint $table) {
            $table->id();
            $table->foreignId('agriculture_group_id')->nullable()->constrained()->nullOnDelete();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('sector', ['Pertanian', 'Perkebunan', 'Peternakan', 'Perikanan', 'Hasil Hutan'])->default('Pertanian');
            $table->string('planting_season', 100)->nullable();
            $table->string('harvest_period', 100)->nullable();
            $table->string('production_volume_note')->nullable();
            $table->decimal('land_area_ha', 10, 2)->nullable();
            $table->text('description')->nullable();
            $table->string('image_path')->nullable();
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('tourism', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category', 80)->default('Wisata Alam');
            $table->string('location')->nullable();
            $table->text('description')->nullable();
            $table->text('facilities')->nullable();
            $table->string('opening_hours', 100)->nullable();
            $table->string('ticket_info', 100)->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_url')->nullable();
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
            $table->softDeletes();
        });

        Schema::create('cultural_activities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->enum('category', ['Budaya Lokal', 'Tradisi Masyarakat', 'Kegiatan Adat', 'Kuliner Tradisional'])->default('Budaya Lokal');
            $table->string('schedule_info', 120)->nullable();
            $table->string('location')->nullable();
            $table->longText('description')->nullable();
            $table->string('image_path')->nullable();
            $table->string('video_url')->nullable();
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('community_groups', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('category', ['Pemuda', 'Perempuan', 'Tani', 'Nelayan', 'Pelaku Usaha', 'Lainnya'])->default('Lainnya');
            $table->string('leader_name')->nullable();
            $table->unsignedInteger('member_count')->nullable();
            $table->text('activities')->nullable();
            $table->boolean('is_active')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('community_groups');
        Schema::dropIfExists('cultural_activities');
        Schema::dropIfExists('tourism');
        Schema::dropIfExists('agriculture_commodities');
        Schema::dropIfExists('agriculture_groups');
        Schema::dropIfExists('bumdes_units');
        Schema::dropIfExists('bumdes');
        Schema::dropIfExists('umkm_products');
        Schema::dropIfExists('umkms');
        Schema::dropIfExists('potentials');
        Schema::dropIfExists('potential_categories');
    }
};
