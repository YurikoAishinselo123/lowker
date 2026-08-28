<?php

namespace App\Policies;

use App\Models\JobVacancy;
use App\Models\User;

class JobVacancyPolicy
{
    public function before(User $user, string $ability): ?bool
    {
        if ($user->isAdmin()) {
            return true;
        }
        return null;
    }

    public function view(User $user, JobVacancy $jobVacancy): bool
    {
        return $user->id === $jobVacancy->user_id;
    }

    public function update(User $user, JobVacancy $jobVacancy): bool
    {
        return $user->id === $jobVacancy->user_id;
    }

    public function delete(User $user, JobVacancy $jobVacancy): bool
    {
        return $user->id === $jobVacancy->user_id;
    }
}
