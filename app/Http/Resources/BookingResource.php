<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BookingResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'uuid' => $this->uuid,
            'student_id' => $this->student_id,
            'tutor_id' => $this->tutor_id,
            'subject_id' => $this->subject_id,
            'scheduled_at' => $this->scheduled_at,
            'duration' => $this->duration,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'payment_method' => $this->payment_method,
            'amount' => $this->amount,
            'platform_fee' => $this->platform_fee,
            'tutor_earnings' => $this->tutor_earnings,
            'notes' => $this->notes,
            'meeting_url' => $this->meeting_url,
            'student_joined_at' => $this->student_joined_at,
            'tutor_joined_at' => $this->tutor_joined_at,
            'student_left_at' => $this->student_left_at,
            'tutor_left_at' => $this->tutor_left_at,
            'completed_at' => $this->completed_at,
            'cancelled_at' => $this->cancelled_at,
            'cancellation_reason' => $this->cancellation_reason,
            'student' => new UserResource($this->whenLoaded('student')),
            'tutor' => new UserResource($this->whenLoaded('tutor')),
            'subject' => new SubjectResource($this->whenLoaded('subject')),
            'review' => new ReviewResource($this->whenLoaded('review')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
