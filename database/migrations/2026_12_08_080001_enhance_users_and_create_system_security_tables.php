<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('position')->nullable()->after('name');
            $table->boolean('is_active')->default(true)->after('password');
            $table->text('app_authentication_secret')->nullable()->after('two_factor_confirmed_at');
            $table->text('app_authentication_recovery_codes')->nullable()->after('app_authentication_secret');
            $table->softDeletes();
        });

        Schema::create('notifications', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->string('type');
            $table->morphs('notifiable');
            $table->text('data');
            $table->timestamp('read_at')->nullable();
            $table->timestamps();
        });

        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('event', 60);
            $table->string('auditable_type')->nullable();
            $table->unsignedBigInteger('auditable_id')->nullable();
            $table->json('old_values')->nullable();
            $table->json('new_values')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->string('url')->nullable();
            $table->text('description')->nullable();
            $table->timestamps();

            $table->index(['auditable_type', 'auditable_id']);
            $table->index('event');
        });

        Schema::create('backup_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('file_name');
            $table->string('disk', 40)->default('private');
            $table->string('file_path');
            $table->unsignedBigInteger('file_size_bytes')->default(0);
            $table->enum('status', ['pending', 'completed', 'failed'])->default('completed');
            $table->enum('type', ['manual', 'scheduled'])->default('manual');
            $table->text('notes')->nullable();
            $table->timestamp('backed_up_at');
            $table->timestamps();
        });

        Schema::create('website_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique();
            $table->string('group', 60)->default('general');
            $table->string('label');
            $table->text('value')->nullable();
            $table->string('type', 30)->default('text');
            $table->boolean('is_public')->default(true);
            $table->boolean('is_demo')->default(false);
            $table->timestamps();

            $table->index('group');
        });

        Schema::create('login_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('email')->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->enum('status', ['success', 'failed', 'locked'])->default('success');
            $table->boolean('mfa_used')->default(false);
            $table->timestamp('logged_in_at');
            $table->timestamps();
        });

        Schema::create('external_service_links', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('category', 80);
            $table->string('url');
            $table->text('description')->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('external_service_links');
        Schema::dropIfExists('login_histories');
        Schema::dropIfExists('website_settings');
        Schema::dropIfExists('backup_logs');
        Schema::dropIfExists('audit_logs');
        Schema::dropIfExists('notifications');

        Schema::table('users', function (Blueprint $table) {
            $table->dropSoftDeletes();
            $table->dropColumn([
                'position',
                'is_active',
                'app_authentication_secret',
                'app_authentication_recovery_codes',
            ]);
        });
    }
};
