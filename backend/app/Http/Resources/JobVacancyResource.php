<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class JobVacancyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'company_id' => $this->company_id,
            'user_id' => $this->user_id,
            'position' => $this->position,
            'qualifications' => $this->qualifications ?? [],
            'job_description' => $this->job_description ?? [],
            'application_method' => $this->application_method,
            'application_destination' => $this->application_destination,
            'application_deadline' => $this->application_deadline?->format('Y-m-d'),
            'generated_content' => $this->generated_content,
            'status' => $this->status,
            'company' => new CompanyResource($this->whenLoaded('company')),
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
