<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('pages', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 160)->unique();
            $table->string('title', 200);
            $table->string('subtitle', 300)->nullable();
            $table->string('hero_image')->nullable();
            $table->longText('content')->nullable();
            $table->string('meta_title', 200)->nullable();
            $table->string('meta_description', 320)->nullable();
            $table->string('canonical_url', 255)->nullable();
            $table->boolean('is_published')->default(true)->index();
            $table->boolean('is_system')->default(false);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::create('job_vacancies', function (Blueprint $table) {
            $table->id();
            $table->string('title', 200);
            $table->string('slug', 220)->unique();
            $table->string('country', 100)->index();
            $table->string('category', 100)->nullable()->index();
            $table->string('company_name', 150)->nullable();
            $table->string('salary', 100)->nullable();
            $table->string('currency', 20)->nullable();
            $table->unsignedInteger('positions_count')->default(1);
            $table->string('contract_period', 100)->nullable();
            $table->text('facilities')->nullable();
            $table->text('requirements')->nullable();
            $table->longText('description');
            $table->string('image')->nullable();
            $table->string('status', 30)->default('published')->index();
            $table->date('expires_at')->nullable();
            $table->boolean('is_featured')->default(false);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('short_description', 500);
            $table->longText('description')->nullable();
            $table->string('icon', 80)->nullable();
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_featured')->default(true);
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('countries', function (Blueprint $table) {
            $table->id();
            $table->string('name', 120);
            $table->string('slug', 140)->unique();
            $table->string('iso_code', 10)->nullable();
            $table->text('description')->nullable();
            $table->text('key_sectors')->nullable();
            $table->string('image')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('sectors', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('slug', 170)->unique();
            $table->string('icon', 100)->nullable();
            $table->text('description')->nullable();
            $table->text('roles_list')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('leadership_members', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('designation', 150);
            $table->string('location', 120)->nullable();
            $table->string('role_group', 40)->default('board')->index();
            $table->longText('message')->nullable();
            $table->text('bio')->nullable();
            $table->string('photo')->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('gallery_items', function (Blueprint $table) {
            $table->id();
            $table->string('title', 150);
            $table->string('caption', 300)->nullable();
            $table->string('category', 50)->default('team')->index();
            $table->string('image');
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('document_items', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('slug', 200)->unique();
            $table->string('category', 50)->default('official_license')->index();
            $table->string('description', 300)->nullable();
            $table->string('file_path');
            $table->string('file_type', 20)->nullable();
            $table->integer('sort_order')->default(0)->index();
            $table->boolean('is_published')->default(true)->index();
            $table->timestamps();
        });

        Schema::create('site_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key', 100)->unique();
            $table->longText('value')->nullable();
            $table->string('group', 50)->default('general')->index();
            $table->string('type', 30)->default('text');
            $table->string('label', 150);
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('action', 80)->index();
            $table->string('subject_type', 120)->nullable();
            $table->unsignedBigInteger('subject_id')->nullable();
            $table->string('description', 500);
            $table->json('properties')->nullable();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent', 500)->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('activity_logs');
        Schema::dropIfExists('site_settings');
        Schema::dropIfExists('document_items');
        Schema::dropIfExists('gallery_items');
        Schema::dropIfExists('leadership_members');
        Schema::dropIfExists('sectors');
        Schema::dropIfExists('countries');
        Schema::dropIfExists('services');
        Schema::dropIfExists('job_vacancies');
        Schema::dropIfExists('pages');
    }
};
