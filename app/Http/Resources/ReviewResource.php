<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ReviewResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_id' => $this->booking_id,
            'student_id' => $this->student_id,
            'tutor_id' => $this->tutor_id,
            'rating' => $this->rating,
            'comment' => $this->comment,
            'is_visible' => $this->is_visible,
            'student' => new UserResource($this->whenLoaded('student')),
            'created_at' => $this->created_at,
        ];
    }
}
