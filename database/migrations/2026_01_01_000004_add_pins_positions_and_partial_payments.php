<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            if (! Schema::hasColumn('users', 'position_title')) {
                $table->string('position_title', 100)->nullable()->after('role');
            }
            if (! Schema::hasColumn('users', 'agent_pin')) {
                $table->string('agent_pin', 255)->nullable()->after('password');
            }
        });

        Schema::table('staff_payroll_dues', function (Blueprint $table): void {
            if (! Schema::hasColumn('staff_payroll_dues', 'paid_amount')) {
                $table->decimal('paid_amount', 10, 2)->default(0)->after('due_amount');
            }
        });

        Schema::table('office_rent_dues', function (Blueprint $table): void {
            if (! Schema::hasColumn('office_rent_dues', 'paid_amount')) {
                $table->decimal('paid_amount', 10, 2)->default(0)->after('due_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('office_rent_dues', function (Blueprint $table): void {
            if (Schema::hasColumn('office_rent_dues', 'paid_amount')) {
                $table->dropColumn('paid_amount');
            }
        });

        Schema::table('staff_payroll_dues', function (Blueprint $table): void {
            if (Schema::hasColumn('staff_payroll_dues', 'paid_amount')) {
                $table->dropColumn('paid_amount');
            }
        });

        Schema::table('users', function (Blueprint $table): void {
            foreach (['position_title', 'agent_pin'] as $col) {
                if (Schema::hasColumn('users', $col)) {
                    $table->dropColumn($col);
                }
            }
        });
    }
};
