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
        Schema::create('candidates', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('full_name', 120);
            $table->string('passport_no', 50)->index();
            $table->string('mofa_no', 50)->nullable()->index();
            $table->date('visa_date')->nullable();
            $table->date('deployment_date')->nullable();
            $table->string('country', 80)->nullable()->index();
            $table->string('stage', 40)->default('New')->index();
            $table->string('shram_ready', 10)->default('No')->index();
            $table->string('job_title', 120)->nullable();
            $table->string('company_name', 120)->nullable();
            $table->string('photo')->nullable();
            $table->timestamps();
        });

        Schema::create('candidate_stage_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('candidate_id')->constrained('candidates')->cascadeOnDelete();
            $table->string('stage', 50);
            $table->foreignId('changed_by')->nullable()->constrained('users')->nullOnDelete();
            $table->string('notes')->nullable();
            $table->timestamp('changed_at')->useCurrent();
        });

        Schema::create('contact_messages', function (Blueprint $table) {
            $table->id();
            $table->string('name', 150);
            $table->string('email', 150);
            $table->string('phone', 50);
            $table->string('subject', 255)->nullable();
            $table->text('message');
            $table->string('status', 20)->default('new')->index();
            $table->string('ip_address', 45)->nullable();
            $table->timestamps();
        });

        Schema::create('office_rent_dues', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('rent_month');
            $table->unsignedSmallInteger('rent_year');
            $table->decimal('due_amount', 10, 2);
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->unique(['rent_month', 'rent_year', 'status'], 'uniq_rent');
        });

        Schema::create('staff_payroll_dues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('staff_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('salary_month');
            $table->unsignedSmallInteger('salary_year');
            $table->decimal('due_amount', 10, 2);
            $table->string('status', 20)->default('pending')->index();
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();
        });

        Schema::create('past_deployments', function (Blueprint $table) {
            $table->id();
            $table->string('candidate_name', 120)->nullable();
            $table->string('passport_no', 50)->nullable();
            $table->string('country', 100)->nullable();
            $table->string('employer', 120)->nullable();
            $table->date('deployment_date')->nullable();
            $table->string('position', 255);
            $table->string('agent_name', 255);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('past_deployments');
        Schema::dropIfExists('staff_payroll_dues');
        Schema::dropIfExists('office_rent_dues');
        Schema::dropIfExists('contact_messages');
        Schema::dropIfExists('candidate_stage_histories');
        Schema::dropIfExists('candidates');
    }
};
