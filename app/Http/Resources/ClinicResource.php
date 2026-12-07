<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClinicResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'examiner_id' => $this->examiner_id,
            'subject_id' => $this->subject_id,
            'title' => $this->title,
            'description' => $this->description,
            'scheduled_at' => $this->scheduled_at,
            'duration' => $this->duration,
            'max_students' => $this->max_students,
            'enrolled_count' => $this->enrollments()->count(),
            'price' => $this->price,
            'status' => $this->status,
            'meeting_url' => $this->meeting_url,
            'examiner' => new UserResource($this->whenLoaded('examiner')),
            'subject' => new SubjectResource($this->whenLoaded('subject')),
            'created_at' => $this->created_at,
        ];
    }
}
