<?php

namespace App\Http\Requests\Vacancy;

use Illuminate\Foundation\Http\FormRequest;

class GeneratePreviewRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'position' => 'required|string|max:255',
            'qualifications' => 'required|array|min:1',
            'qualifications.*' => 'required|string',
            'job_description' => 'required|array|min:1',
            'job_description.*' => 'required|string',
            'application_method' => 'required|in:email,website',
            'application_destination' => 'required|string|max:255',
            'application_deadline' => 'required|date',
        ];
    }
}
