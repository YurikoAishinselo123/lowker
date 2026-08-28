<?php

namespace App\Http\Requests\Vacancy;

use Illuminate\Foundation\Http\FormRequest;

class JobVacancyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'nullable|string|max:255',
            'position' => 'required|string|max:255',
            'qualifications' => 'required|array|min:1',
            'qualifications.*' => 'required|string|max:1000',
            'job_description' => 'required|array|min:1',
            'job_description.*' => 'required|string|max:1000',
            'application_method' => 'required|in:email,website',
            'application_destination' => 'required|string|max:255',
            'application_deadline' => 'required|date',
            'generated_content' => 'nullable|string',
            'status' => 'nullable|in:draft,published,closed,archived',
            'regenerate' => 'nullable|boolean',
        ];
    }
}
