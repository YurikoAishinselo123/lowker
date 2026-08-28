<?php

namespace App\Http\Requests\Company;

use Illuminate\Foundation\Http\FormRequest;

class CompanyRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'company_name' => 'required|string|max:255',
            'company_email' => 'required|email|max:255',
            'pic_name' => 'required|string|max:255',
            'pic_position' => 'required|string|max:255',
            'pic_contact' => 'required|string|max:255',
            'province_id' => 'required|exists:provinces,id',
            'company_sector_id' => 'required|exists:company_sectors,id',
            'job_vacancy_count' => 'nullable|integer|min:0',
            'application_method' => 'required|in:email,website',
            'application_destination' => 'required|string|max:255',
        ];
    }
}
