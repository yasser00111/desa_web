<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('map_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('color_hex', 16)->default('#14532D');
            $table->string('icon_name', 60)->default('MapPin');
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('map_locations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('map_category_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('address')->nullable();
            $table->text('description')->nullable();
            $table->string('photo_path')->nullable();
            $table->decimal('latitude', 10, 7);
            $table->decimal('longitude', 10, 7);
            $table->string('related_url')->nullable();
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });

        Schema::create('map_boundaries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->enum('boundary_type', ['desa', 'dusun', 'zona'])->default('desa');
            $table->json('geojson_coordinates');
            $table->string('stroke_color', 16)->default('#14532D');
            $table->string('fill_color', 16)->default('#2E7D32');
            $table->decimal('fill_opacity', 3, 2)->default(0.15);
            $table->boolean('is_active')->default(true);
            $table->enum('verification_status', ['demo', 'draft', 'verified'])->default('demo');
            $table->boolean('is_demo')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('map_boundaries');
        Schema::dropIfExists('map_locations');
        Schema::dropIfExists('map_categories');
    }
};
