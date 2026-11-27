<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\TutorProfile;
use App\Models\User;
use App\Models\Booking;
use App\Models\Review;
use Carbon\Carbon;

class TutorReviewSeeder extends Seeder
{
    // Dummy student first names and last names for variety
    private array $firstNames = [
        'Amina','Brian','Cynthia','David','Esther','Felix','Grace','Hassan',
        'Irene','James','Kamau','Lilian','Moses','Nancy','Oliver','Priscilla',
        'Quentin','Rose','Samuel','Tabitha','Usman','Vivian','Wanjiku','Xavier',
        'Yvonne','Zainab','Achieng','Benedict','Chebet','Dennis','Eunice',
        'Fatuma','George','Hellen','Isaac','Janet','Kevin','Leila','Martin',
        'Njeri','Omondi','Patricia','Rashid','Sospeter','Triza','Uchenna',
        'Veronica','Waweru','Xola','Yusuf','Zora',
    ];

    private array $lastNames = [
        'Mwangi','Odhiambo','Kimani','Wekesa','Njuguna','Otieno','Kamau',
        'Kipchoge','Abubakar','Gathoni','Muriuki','Cheruiyot','Ouma','Karanja',
        'Mutua','Simiyu','Ngugi','Rotich','Achola','Muthomi','Barasa','Chege',
        'Dida','Ekisa','Farah','Gitau','Hamisi','Irungu','Juma','Kibera',
    ];

    // Realistic written reviews keyed by rating
    private array $reviewsByRating = [
        5 => [
            "Absolutely brilliant tutor! My daughter went from failing Mathematics to scoring an A in her mocks. The way she breaks down concepts is unmatched.",
            "Very patient and thorough. My son finally understands quadratic equations after struggling for two years. Highly recommend!",
            "Exceptional teacher. She identified gaps in my child's understanding that other tutors missed completely. Worth every shilling.",
            "My KCSE preparation improved dramatically after just four sessions. The past paper walkthroughs were incredibly useful.",
            "Best tutor on this platform by far. Always on time, well-prepared, and genuinely cares about the learner's progress.",
            "My child's confidence in Science has shot up. She now volunteers answers in class — something that never happened before.",
            "Outstanding sessions every single time. The explanations are clear, the pace is right, and the follow-up questions really consolidate learning.",
            "Transformed my understanding of Chemistry in ways school never did. Patient, knowledgeable and always encouraging.",
            "Thorough, professional and very engaging. My son actually looks forward to the sessions now — that says everything.",
            "Five stars without hesitation. The tutor tailored every lesson to exactly where I was struggling. Real results, real fast.",
            "My Form 4 daughter improved her English composition marks from D+ to B+ in one term. The structured approach to essay writing was a game changer.",
            "Excellent grasp of the CBC curriculum. Made complex Science topics easy to understand and always brought creative examples.",
            "Very well-prepared for every session. Sent practice exercises beforehand and reviewed them thoroughly during the lesson.",
            "My son's attitude toward studying completely changed after a few sessions. The tutor is both knowledgeable and inspiring.",
            "Helped me prepare for university entrance exams. The attention to detail and subject mastery is extraordinary.",
        ],
        4 => [
            "Good tutor overall. My child's grades improved and she is more confident in class. Would have liked slightly more homework exercises.",
            "Very solid sessions. Clear explanations and good rapport with my son. We'll definitely continue booking.",
            "Knowledgeable and punctual. Sometimes the pace was a little fast but always happy to revisit when asked.",
            "My daughter improved her Maths results noticeably. The tutor is patient and knows the subject well.",
            "Good experience. The sessions are well-structured and my child comes away with better understanding each time.",
            "Reliable and professional. Covers the syllabus systematically and always checks for understanding before moving on.",
            "My son enjoys the sessions and his grades are improving steadily. Very satisfied with the quality of teaching.",
            "Four solid stars. Great explanations, very responsive on the platform, and always prepares well for each lesson.",
            "Helped me with my KCSE revision effectively. Would have liked a bit more focus on past paper practice.",
            "Very good tutor. My daughter improved from a C to a B in Biology. The diagrams and mnemonics really helped.",
            "Sessions are always productive. The tutor explains concepts from first principles which helps my child genuinely understand, not just memorise.",
            "Professional and easy to follow. My son has become more organised in his approach to answering exam questions.",
            "Good tutor, very responsive. Occasionally we had minor connectivity issues but the tutor always stayed to complete the session.",
            "Solid teaching. My daughter appreciated the real-life examples used to explain Chemistry reactions.",
            "Four stars. Good content, good attitude. Looking forward to continuing the sessions next term.",
        ],
        // We use 4 and 5 only since we want >= 4.5 average
        // But we include some 4s to make it realistic — the average will still be >= 4.5
    ];

    public function run(): void
    {
        // Get all approved tutors
        $approvedTutors = TutorProfile::where('is_approved', true)
            ->with('user')
            ->get();

        if ($approvedTutors->isEmpty()) {
            $this->command->warn('No approved tutors found. Run TutorSeeder first.');
            return;
        }

        // Get or create dummy student users for reviews
        $students = $this->getOrCreateStudents(15);

        $totalReviews = 0;

        foreach ($approvedTutors as $profile) {
            // Determine how many reviews this tutor gets (7–14, varied)
            $reviewCount = rand(7, 14);

            // Build a rating distribution that guarantees avg >= 4.5
            // Strategy: mix of 5s and 4s where 5s outnumber 4s
            $ratings = $this->buildRatings($reviewCount);

            $createdAt = now()->subMonths(6);

            foreach ($ratings as $i => $rating) {
                // Pick a random student
                $student = $students->random();

                // Pick a review comment matching the rating
                $comments = $this->reviewsByRating[$rating];
                $comment  = $comments[array_rand($comments)];

                // Spread created_at dates over the past 6 months
                $reviewDate = now()->subDays(rand(1, 180));

                // Check if a review already exists for this tutor from this student
                // (use a fake booking_id approach since we're seeding without real bookings)
                $existingForStudent = Review::where('tutor_id', $profile->user_id)
                    ->where('student_id', $student->id)
                    ->exists();

                if ($existingForStudent) {
                    // Pick a different student
                    $otherStudents = $students->where('id', '!=', $student->id);
                    if ($otherStudents->isEmpty()) continue;
                    $student = $otherStudents->random();
                }

                // Create a fake completed booking to satisfy the foreign key
                $booking = Booking::create([
                    'uuid'             => \Illuminate\Support\Str::uuid(),
                    'student_id'       => $student->id,
                    'tutor_id'         => $profile->user_id,
                    'subject_id'       => null,
                    'scheduled_at'     => $reviewDate->copy()->subHours(1),
                    'duration_minutes' => [20, 40, 60][array_rand([20, 40, 60])],
                    'session_type'     => 'individual',
                    'status'           => 'completed',
                    'total_amount'     => [300, 600, 900][array_rand([300, 600, 900])],
                    'student_notes'    => 'Seeded booking for review',
                    'meeting_room'     => 'seed-room-' . uniqid(),
                    'completed_at'     => $reviewDate,
                    'created_at'       => $reviewDate,
                    'updated_at'       => $reviewDate,
                ]);

                Review::create([
                    'booking_id'  => $booking->id,
                    'student_id'  => $student->id,
                    'tutor_id'    => $profile->user_id,
                    'rating'      => $rating,
                    'comment'     => $comment,
                    'is_visible'  => true,
                    'created_at'  => $reviewDate,
                    'updated_at'  => $reviewDate,
                ]);

                $totalReviews++;
            }

            // Update the tutor profile's cached rating and session count
            $reviews     = Review::where('tutor_id', $profile->user_id)->where('is_visible', true)->get();
            $avgRating   = round($reviews->avg('rating'), 2);
            $totalSess   = Booking::where('tutor_id', $profile->user_id)
                ->where('status', 'completed')
                ->count();

            $profile->update([
                'rating_avg'      => $avgRating,
                'total_reviews'   => $reviews->count(),
                'total_sessions'  => $totalSess,
            ]);

            $this->command->info(
                "  ✓ {$profile->user->name}: {$reviewCount} reviews, avg {$avgRating} ★"
            );
        }

        $this->command->info("\n✅ Seeded {$totalReviews} reviews across {$approvedTutors->count()} tutors.");
    }

    /**
     * Build an array of ratings that average >= 4.5
     * Mix of 5s and 4s — heavier on 5s.
     */
    private function buildRatings(int $count): array
    {
        $ratings = [];

        // We want avg >= 4.5, so at minimum half must be 5s
        // Use a random split: 60-80% fives, rest fours
        $fivePercent = rand(60, 85) / 100;
        $fiveCount   = (int) ceil($count * $fivePercent);
        $fourCount   = $count - $fiveCount;

        for ($i = 0; $i < $fiveCount; $i++) $ratings[] = 5;
        for ($i = 0; $i < $fourCount; $i++) $ratings[] = 4;

        // Shuffle so ratings don't appear in order
        shuffle($ratings);

        return $ratings;
    }

    /**
     * Get 15 existing student users or create them if fewer exist.
     */
    private function getOrCreateStudents(int $needed): \Illuminate\Support\Collection
    {
        $existing = User::where('role', 'student')
            ->where('is_active', true)
            ->inRandomOrder()
            ->limit($needed)
            ->get();

        $toCreate = $needed - $existing->count();

        $created = collect();
        for ($i = 0; $i < $toCreate; $i++) {
            $firstName = $this->firstNames[array_rand($this->firstNames)];
            $lastName  = $this->lastNames[array_rand($this->lastNames)];
            $name      = "{$firstName} {$lastName}";
            $email     = strtolower($firstName . '.' . $lastName . rand(10, 99) . '@example.com');

            $created->push(User::create([
                'name'     => $name,
                'email'    => $email,
                'password' => bcrypt('password'),
                'role'     => 'student',
                'is_active'=> true,
            ]));
        }

        return $existing->merge($created);
    }
}
