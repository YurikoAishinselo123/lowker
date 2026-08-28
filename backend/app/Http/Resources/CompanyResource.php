<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class CompanyResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'user_id' => $this->user_id,
            'company_name' => $this->company_name,
            'company_email' => $this->company_email,
            'pic_name' => $this->pic_name,
            'pic_position' => $this->pic_position,
            'pic_contact' => $this->pic_contact,
            'province_id' => $this->province_id,
            'company_sector_id' => $this->company_sector_id,
            'job_vacancy_count' => $this->job_vacancy_count,
            'application_method' => $this->application_method,
            'application_destination' => $this->application_destination,
            'completion_percentage' => $this->completion_percentage,
            'province' => new ProvinceResource($this->whenLoaded('province')),
            'company_sector' => new CompanySectorResource($this->whenLoaded('companySector')),
            'job_vacancies_count' => $this->whenCounted('jobVacancies'),
            'job_vacancies' => JobVacancyResource::collection($this->whenLoaded('jobVacancies')),
            'user' => new UserResource($this->whenLoaded('user')),
            'created_at' => $this->created_at?->toIso8601String(),
            'updated_at' => $this->updated_at?->toIso8601String(),
        ];
    }
}
