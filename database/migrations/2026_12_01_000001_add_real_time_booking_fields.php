<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // Add real-time availability fields to tutor_profiles
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->boolean('is_online')->default(false)->after('is_approved');
            $table->timestamp('online_until')->nullable()->after('is_online');
            $table->integer('missed_requests_count')->default(0)->after('online_until');
            $table->timestamp('last_online_at')->nullable()->after('missed_requests_count');
        });

        // Add booking request tracking fields to bookings table
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('tutor_response_deadline')->nullable()->after('status');
            $table->integer('attempt_number')->default(1)->after('tutor_response_deadline');
            $table->json('tutor_attempts')->nullable()->after('attempt_number'); // Track all tutors contacted
            $table->string('decline_reason')->nullable()->after('tutor_attempts');
            $table->timestamp('confirmed_at')->nullable()->after('decline_reason');
            $table->timestamp('declined_at')->nullable()->after('confirmed_at');
            $table->timestamp('expired_at')->nullable()->after('declined_at');
        });

        // Create unique constraint to prevent double bookings
        // A tutor can have only ONE confirmed/pending booking per time slot
        Schema::table('bookings', function (Blueprint $table) {
            // Add index for quick lookups
            $table->index(['tutor_id', 'scheduled_at', 'status'], 'idx_tutor_time_status');
        });
    }

    public function down(): void
    {
        Schema::table('tutor_profiles', function (Blueprint $table) {
            $table->dropColumn(['is_online', 'online_until', 'missed_requests_count', 'last_online_at']);
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->dropIndex('idx_tutor_time_status');
            $table->dropColumn([
                'tutor_response_deadline',
                'attempt_number',
                'tutor_attempts',
                'decline_reason',
                'confirmed_at',
                'declined_at',
                'expired_at'
            ]);
        });
    }
};
