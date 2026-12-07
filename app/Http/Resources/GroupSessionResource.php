<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class GroupSessionResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'tutor_id' => $this->tutor_id,
            'subject_id' => $this->subject_id,
            'title' => $this->title,
            'description' => $this->description,
            'scheduled_at' => $this->scheduled_at,
            'duration' => $this->duration,
            'max_students' => $this->max_students,
            'enrolled_count' => $this->enrolled_count ?? $this->enrollments()->count(),
            'price_per_student' => $this->price_per_student,
            'status' => $this->status,
            'meeting_url' => $this->meeting_url,
            'tutor' => new UserResource($this->whenLoaded('tutor')),
            'subject' => new SubjectResource($this->whenLoaded('subject')),
            'created_at' => $this->created_at,
        ];
    }
}
