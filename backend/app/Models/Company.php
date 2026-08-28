<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Company extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'company_name',
        'company_email',
        'pic_name',
        'pic_position',
        'pic_contact',
        'province_id',
        'company_sector_id',
        'job_vacancy_count',
        'application_method',
        'application_destination',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function province(): BelongsTo
    {
        return $this->belongsTo(Province::class);
    }

    public function companySector(): BelongsTo
    {
        return $this->belongsTo(CompanySector::class, 'company_sector_id');
    }

    public function jobVacancies(): HasMany
    {
        return $this->hasMany(JobVacancy::class);
    }

    /**
     * Calculate profile completion percentage.
     */
    public function getCompletionPercentageAttribute(): int
    {
        $fields = [
            $this->company_name,
            $this->company_email,
            $this->pic_name,
            $this->pic_position,
            $this->pic_contact,
            $this->province_id,
            $this->company_sector_id,
            $this->application_method,
            $this->application_destination,
        ];

        $filled = count(array_filter($fields, fn($f) => !empty($f)));
        return (int) round(($filled / count($fields)) * 100);
    }
}
