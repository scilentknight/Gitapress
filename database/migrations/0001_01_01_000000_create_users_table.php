<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('full_name')->nullable()->after('name');
            $table->string('phone')->nullable()->unique()->after('email');
            $table->boolean('is_phone_verified')->default(false)->after('phone');
            $table->timestamp('phone_verified_at')->nullable()->after('is_phone_verified');
            $table->string('login_medium')->nullable()->after('phone_verified_at');
            $table->string('profile_photo_path')->nullable()->after('login_medium');
        });

        Schema::create('phone_verifications', function (Blueprint $table) {
            $table->id();
            $table->string('phone')->unique();
            $table->string('token');
            $table->unsignedInteger('otp_hit_count')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_verifications');

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique(['phone']);
            $table->dropColumn([
                'full_name',
                'phone',
                'is_phone_verified',
                'phone_verified_at',
                'login_medium',
                'profile_photo_path',
            ]);
        });
    }
};



