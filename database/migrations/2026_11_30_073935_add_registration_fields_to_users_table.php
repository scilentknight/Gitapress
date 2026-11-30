
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add missing columns only
        Schema::table('users', function (Blueprint $table) {

            if (!Schema::hasColumn('users', 'full_name')) {
                $table->string('full_name')->nullable();
            }

            if (!Schema::hasColumn('users', 'phone')) {
                $table->string('phone')->nullable();
            }

            if (!Schema::hasColumn('users', 'is_phone_verified')) {
                $table->boolean('is_phone_verified')->default(false);
            }

            if (!Schema::hasColumn('users', 'phone_verified_at')) {
                $table->timestamp('phone_verified_at')->nullable();
            }

            if (!Schema::hasColumn('users', 'login_medium')) {
                $table->string('login_medium')->nullable();
            }

            if (!Schema::hasColumn('users', 'profile_photo_path')) {
                $table->string('profile_photo_path')->nullable();
            }
        });

        // Add unique phone index if it does not exist
        $indexes = DB::select("SHOW INDEX FROM users WHERE Key_name = 'users_phone_unique'");

        if (empty($indexes)) {
            Schema::table('users', function (Blueprint $table) {
                $table->unique('phone', 'users_phone_unique');
            });
        }

        // Create OTP table only if it does not exist
        if (!Schema::hasTable('phone_verifications')) {
            Schema::create('phone_verifications', function (Blueprint $table) {
                $table->id();
                $table->string('phone')->unique();
                $table->string('token');
                $table->unsignedInteger('otp_hit_count')->default(0);
                $table->timestamps();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('phone_verifications');

        Schema::table('users', function (Blueprint $table) {
            $table->dropUnique('users_phone_unique');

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
