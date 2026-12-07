<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class TutorProfileResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'bio' => $this->bio,
            'hourly_rate' => $this->hourly_rate,
            'rating_avg' => $this->rating_avg,
            'total_reviews' => $this->total_reviews,
            'total_sessions' => $this->total_sessions,
            'approval_status' => $this->approval_status,
            'rejection_reason' => $this->rejection_reason,
            'is_verified' => $this->is_verified,
            'is_examiner' => $this->is_examiner,
            'slug' => $this->slug,
            'subjects' => SubjectResource::collection($this->whenLoaded('subjects')),
            'availability' => $this->whenLoaded('availability'),
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at,
        ];
    }
}
