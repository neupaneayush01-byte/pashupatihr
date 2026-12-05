<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_owner')->default(false)->after('role');
            $table->boolean('must_change_password')->default(false)->after('password');
            $table->json('permissions')->nullable()->after('status');
            $table->string('email_otp_code')->nullable()->after('remember_token');
            $table->timestamp('email_otp_expires_at')->nullable()->after('email_otp_code');
            $table->timestamp('last_verified_at')->nullable()->after('last_login');
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->json('dossier_files')->nullable()->after('photo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'is_owner',
                'must_change_password',
                'permissions',
                'email_otp_code',
                'email_otp_expires_at',
                'last_verified_at',
            ]);
        });

        Schema::table('candidates', function (Blueprint $table) {
            $table->dropColumn('dossier_files');
        });
    }
};
