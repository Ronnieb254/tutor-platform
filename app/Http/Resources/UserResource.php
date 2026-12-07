<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class UserResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'email' => $this->email,
            'phone' => $this->phone,
            'role' => $this->role,
            'is_active' => $this->is_active,
            'email_verified_at' => $this->email_verified_at,
            'curriculum' => $this->curriculum,
            'age' => $this->age,
            'grade_level' => $this->grade_level,
            'has_2fa_enabled' => $this->google2fa_secret !== null,
            'avatar_url' => $this->avatar ? asset('storage/' . $this->avatar) : null,
            'created_at' => $this->created_at,
            'tutor_profile' => $this->when(
                $this->role === 'tutor' && $this->tutorProfile,
                fn() => new TutorProfileResource($this->tutorProfile)
            ),
        ];
    }
}
