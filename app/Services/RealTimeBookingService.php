<?php

namespace App\Services;

use App\Models\Booking;
use App\Models\TutorProfile;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Notification;

class RealTimeBookingService
{
    const RESPONSE_TIMEOUT_MINUTES = 5;
    const MAX_MISSED_REQUESTS = 3;
    const EXTENSION_MINUTES = 30;
    const EXTENSION_WARNING_MINUTES = 5;

    /**
     * Set tutor online for a specific duration
     */
    public function goOnline(TutorProfile $tutor, int $minutes): bool
    {
        try {
            $tutor->update([
                'is_online' => true,
                'online_until' => now()->addMinutes($minutes),
                'missed_requests_count' => 0, // Reset on new session
                'last_online_at' => now(),
            ]);

            Log::info("Tutor {$tutor->id} went online until " . $tutor->online_until);
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to set tutor online: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Set tutor offline
     */
    public function goOffline(TutorProfile $tutor): bool
    {
        try {
            $tutor->update([
                'is_online' => false,
                'online_until' => null,
            ]);

            Log::info("Tutor {$tutor->id} went offline");
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to set tutor offline: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Extend tutor's online time
     */
    public function extendOnlineTime(TutorProfile $tutor, int $additionalMinutes = self::EXTENSION_MINUTES): bool
    {
        if (!$tutor->is_online) {
            return false;
        }

        try {
            $newUntil = $tutor->online_until 
                ? Carbon::parse($tutor->online_until)->addMinutes($additionalMinutes)
                : now()->addMinutes($additionalMinutes);

            $tutor->update(['online_until' => $newUntil]);

            Log::info("Tutor {$tutor->id} extended online time until {$newUntil}");
            return true;
        } catch (\Exception $e) {
            Log::error("Failed to extend tutor online time: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Check if tutor needs to show "Still available?" prompt
     */
    public function needsExtensionPrompt(TutorProfile $tutor): bool
    {
        if (!$tutor->is_online || !$tutor->online_until) {
            return false;
        }

        $minutesRemaining = now()->diffInMinutes($tutor->online_until, false);
        return $minutesRemaining > 0 && $minutesRemaining <= self::EXTENSION_WARNING_MINUTES;
    }

    /**
     * Get all truly online tutors (online flag + not expired)
     */
    public function getOnlineTutors($subjectId = null)
    {
        $query = TutorProfile::where('is_online', true)
            ->where('is_approved', true)
            ->where(function($q) {
                $q->whereNull('online_until')
                  ->orWhere('online_until', '>', now());
            });

        if ($subjectId) {
            $query->whereHas('subjects', function($q) use ($subjectId) {
                $q->where('subjects.id', $subjectId);
            });
        }

        return $query->with(['user', 'subjects'])
            ->orderByDesc('rating_avg')
            ->orderBy('hourly_rate')
            ->get();
    }

    /**
     * Find best available tutor for a booking request
     */
    public function findBestAvailableTutor($subjectId, $scheduledAt, $duration, $excludeTutorIds = [])
    {
        return TutorProfile::where('is_online', true)
            ->where('is_approved', true)
            ->where(function($q) {
                $q->whereNull('online_until')
                  ->orWhere('online_until', '>', now());
            })
            ->whereHas('subjects', function($q) use ($subjectId) {
                $q->where('subjects.id', $subjectId);
            })
            ->whereNotIn('id', $excludeTutorIds)
            ->whereDoesntHave('bookings', function($q) use ($scheduledAt, $duration) {
                // Check for overlapping confirmed bookings
                $endTime = Carbon::parse($scheduledAt)->addMinutes($duration);
                $q->where('status', 'confirmed')
                  ->where(function($overlap) use ($scheduledAt, $endTime) {
                      $overlap->whereBetween('scheduled_at', [$scheduledAt, $endTime])
                              ->orWhere(function($q2) use ($scheduledAt) {
                                  $q2->where('scheduled_at', '<=', $scheduledAt)
                                     ->whereRaw('DATE_ADD(scheduled_at, INTERVAL duration MINUTE) > ?', [$scheduledAt]);
                              });
                  });
            })
            ->with(['user', 'subjects'])
            ->orderByDesc('rating_avg')
            ->orderBy('hourly_rate')
            ->first();
    }

    /**
     * Create a pending booking request
     */
    public function createBookingRequest(array $data): ?Booking
    {
        try {
            $tutor = $this->findBestAvailableTutor(
                $data['subject_id'],
                $data['scheduled_at'],
                $data['duration'],
                []
            );

            if (!$tutor) {
                return null;
            }

            $booking = Booking::create([
                'student_id' => $data['student_id'],
                'tutor_id' => $tutor->user_id,
                'subject_id' => $data['subject_id'],
                'scheduled_at' => $data['scheduled_at'],
                'duration' => $data['duration'],
                'status' => 'pending',
                'tutor_response_deadline' => now()->addMinutes(self::RESPONSE_TIMEOUT_MINUTES),
                'attempt_number' => 1,
                'tutor_attempts' => json_encode([
                    [
                        'tutor_id' => $tutor->user_id,
                        'attempted_at' => now()->toIso8601String(),
                        'status' => 'pending',
                    ]
                ]),
                'amount' => $this->calculateAmount($tutor, $data['duration']),
            ]);

            // Send notification to tutor
            $this->notifyTutor($tutor->user, $booking);

            Log::info("Booking request {$booking->id} created for tutor {$tutor->user_id}");
            return $booking;

        } catch (\Exception $e) {
            Log::error("Failed to create booking request: " . $e->getMessage());
            return null;
        }
    }

    /**
     * Tutor accepts the booking
     */
    public function acceptBooking(Booking $booking, int $tutorId): array
    {
        DB::beginTransaction();
        try {
            // Double-check the tutor doesn't have a conflicting confirmed booking
            $hasConflict = Booking::where('tutor_id', $tutorId)
                ->where('status', 'confirmed')
                ->where('id', '!=', $booking->id)
                ->where(function($q) use ($booking) {
                    $endTime = Carbon::parse($booking->scheduled_at)->addMinutes($booking->duration);
                    $q->whereBetween('scheduled_at', [$booking->scheduled_at, $endTime])
                      ->orWhere(function($q2) use ($booking) {
                          $q2->where('scheduled_at', '<=', $booking->scheduled_at)
                             ->whereRaw('DATE_ADD(scheduled_at, INTERVAL duration MINUTE) > ?', [$booking->scheduled_at]);
                      });
                })
                ->exists();

            if ($hasConflict) {
                DB::rollBack();
                // Try next tutor
                $this->moveToNextTutor($booking);
                return ['success' => false, 'message' => 'Time slot no longer available'];
            }

            $booking->update([
                'status' => 'confirmed',
                'confirmed_at' => now(),
                'tutor_response_deadline' => null,
            ]);

            // Reset missed request count
            $booking->tutor->tutorProfile->update(['missed_requests_count' => 0]);

            // Notify student
            $this->notifyStudent($booking->student, $booking, 'confirmed');

            DB::commit();
            Log::info("Booking {$booking->id} confirmed by tutor {$tutorId}");

            return ['success' => true, 'message' => 'Booking confirmed'];

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error("Failed to accept booking: " . $e->getMessage());
            return ['success' => false, 'message' => 'Failed to confirm booking'];
        }
    }

    /**
     * Tutor declines the booking
     */
    public function declineBooking(Booking $booking, int $tutorId, ?string $reason = null): bool
    {
        try {
            $booking->update([
                'status' => 'declined',
                'declined_at' => now(),
                'decline_reason' => $reason,
            ]);

            // Reset missed request count (they responded)
            $booking->tutor->tutorProfile->update(['missed_requests_count' => 0]);

            // Move to next tutor
            $this->moveToNextTutor($booking);

            Log::info("Booking {$booking->id} declined by tutor {$tutorId}");
            return true;

        } catch (\Exception $e) {
            Log::error("Failed to decline booking: " . $e->getMessage());
            return false;
        }
    }

    /**
     * Handle expired booking request (no response from tutor)
     */
    public function handleExpiredBooking(Booking $booking): void
    {
        try {
            $booking->update([
                'status' => 'expired',
                'expired_at' => now(),
            ]);

            // Increment missed request count
            $tutor = $booking->tutor->tutorProfile;
            $newCount = $tutor->missed_requests_count + 1;
            $tutor->update(['missed_requests_count' => $newCount]);

            // Auto-offline after 3 missed requests
            if ($newCount >= self::MAX_MISSED_REQUESTS) {
                $this->goOffline($tutor);
                // Notify tutor they were switched offline
                $this->notifyTutorAutoOffline($booking->tutor);
            }

            // Move to next tutor
            $this->moveToNextTutor($booking);

            Log::info("Booking {$booking->id} expired, tutor missed request (count: {$newCount})");

        } catch (\Exception $e) {
            Log::error("Failed to handle expired booking: " . $e->getMessage());
        }
    }

    /**
     * Move to the next available tutor
     */
    protected function moveToNextTutor(Booking $booking): void
    {
        // Get list of already-tried tutors
        $attempts = json_decode($booking->tutor_attempts, true) ?? [];
        $excludeTutorIds = collect($attempts)->pluck('tutor_id')->toArray();

        // Find next best tutor
        $nextTutor = $this->findBestAvailableTutor(
            $booking->subject_id,
            $booking->scheduled_at,
            $booking->duration,
            $excludeTutorIds
        );

        if (!$nextTutor) {
            // No more tutors available
            $booking->update([
                'status' => 'cancelled',
                'notes' => 'No tutors available',
            ]);
            $this->notifyStudent($booking->student, $booking, 'no_tutors');
            Log::info("Booking {$booking->id} cancelled - no tutors available");
            return;
        }

        // Update booking with new tutor
        $attempts[] = [
            'tutor_id' => $nextTutor->user_id,
            'attempted_at' => now()->toIso8601String(),
            'status' => 'pending',
        ];

        $booking->update([
            'tutor_id' => $nextTutor->user_id,
            'status' => 'pending',
            'tutor_response_deadline' => now()->addMinutes(self::RESPONSE_TIMEOUT_MINUTES),
            'attempt_number' => count($attempts),
            'tutor_attempts' => json_encode($attempts),
            'declined_at' => null,
            'expired_at' => null,
            'decline_reason' => null,
        ]);

        // Notify new tutor
        $this->notifyTutor($nextTutor->user, $booking);

        Log::info("Booking {$booking->id} moved to next tutor {$nextTutor->user_id} (attempt " . count($attempts) . ")");
    }

    /**
     * Calculate booking amount based on tutor rate and duration
     */
    protected function calculateAmount(TutorProfile $tutor, int $duration): float
    {
        $sessionPrices = TutorProfile::sessionPrices();
        
        // Try to find exact match
        $key = "{$duration}_individual";
        if (isset($sessionPrices[$key])) {
            return $sessionPrices[$key]['price'];
        }

        // Fallback: calculate proportionally
        return round(($tutor->hourly_rate / 60) * $duration, 2);
    }

    /**
     * Send notification to tutor about new booking request
     */
    protected function notifyTutor(User $tutor, Booking $booking): void
    {
        // TODO: Implement push notification, email, SMS
        Log::info("Notifying tutor {$tutor->id} about booking request {$booking->id}");
    }

    /**
     * Send notification to student about booking status
     */
    protected function notifyStudent(User $student, Booking $booking, string $type): void
    {
        // TODO: Implement push notification, email, SMS
        Log::info("Notifying student {$student->id} about booking {$booking->id} ({$type})");
    }

    /**
     * Notify tutor they were automatically switched offline
     */
    protected function notifyTutorAutoOffline(User $tutor): void
    {
        // TODO: Implement notification
        Log::info("Notifying tutor {$tutor->id} they were auto-switched offline");
    }

    /**
     * Clean up expired online statuses (cron job)
     */
    public function cleanupExpiredOnlineStatuses(): int
    {
        $count = TutorProfile::where('is_online', true)
            ->whereNotNull('online_until')
            ->where('online_until', '<', now())
            ->update([
                'is_online' => false,
                'online_until' => null,
            ]);

        Log::info("Cleaned up {$count} expired online statuses");
        return $count;
    }

    /**
     * Process expired booking requests (cron job)
     */
    public function processExpiredBookings(): int
    {
        $expiredBookings = Booking::where('status', 'pending')
            ->whereNotNull('tutor_response_deadline')
            ->where('tutor_response_deadline', '<', now())
            ->get();

        foreach ($expiredBookings as $booking) {
            $this->handleExpiredBooking($booking);
        }

        Log::info("Processed {$expiredBookings->count()} expired booking requests");
        return $expiredBookings->count();
    }
}
