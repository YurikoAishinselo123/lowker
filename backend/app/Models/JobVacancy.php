<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class JobVacancy extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'user_id',
        'position',
        'qualifications',
        'job_description',
        'application_method',
        'application_destination',
        'application_deadline',
        'generated_content',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'qualifications' => 'array',
            'job_description' => 'array',
            'application_deadline' => 'date:Y-m-d',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }
}
