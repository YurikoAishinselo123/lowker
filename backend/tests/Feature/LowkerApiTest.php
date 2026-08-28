<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\CompanySector;
use App\Models\JobVacancy;
use App\Models\Province;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class LowkerApiTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    public function test_can_fetch_provinces_and_sectors(): void
    {
        $resProvinces = $this->getJson('/api/provinces');
        $resProvinces->assertStatus(200)
            ->assertJsonStructure(['success', 'data' => [['id', 'name', 'code']]]);
        $this->assertCount(38, $resProvinces->json('data'));

        $resSectors = $this->getJson('/api/company-sectors');
        $resSectors->assertStatus(200)
            ->assertJsonStructure(['success', 'data' => [['id', 'name', 'status']]]);
        $this->assertGreaterThanOrEqual(20, count($resSectors->json('data')));
    }

    public function test_user_can_register_and_login(): void
    {
        $registerRes = $this->postJson('/api/auth/register', [
            'name' => 'New Employer',
            'email' => 'employer@company.test',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $registerRes->assertStatus(201)
            ->assertJson(['success' => true])
            ->assertJsonStructure(['data' => ['user' => ['id', 'name', 'email', 'role'], 'token']]);

        $loginRes = $this->postJson('/api/auth/login', [
            'email' => 'employer@company.test',
            'password' => 'password123',
        ]);

        $loginRes->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonStructure(['data' => ['user', 'token']]);
    }

    public function test_company_profile_crud_and_completion(): void
    {
        $user = User::where('email', 'user@lowker.test')->first();
        $token = $user->createToken('test')->plainTextToken;

        $province = Province::first();
        $sector = CompanySector::first();

        $updateRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->putJson('/api/company', [
                'company_name' => 'PT Testing Mandiri',
                'company_email' => 'contact@mandiri.test',
                'pic_name' => 'John PIC',
                'pic_position' => 'Talent Acquisition',
                'pic_contact' => '081299990000',
                'province_id' => $province->id,
                'company_sector_id' => $sector->id,
                'job_vacancy_count' => 5,
                'application_method' => 'email',
                'application_destination' => 'career@mandiri.test',
            ]);

        $updateRes->assertStatus(200)
            ->assertJson(['success' => true])
            ->assertJsonPath('data.company_name', 'PT Testing Mandiri')
            ->assertJsonPath('data.completion_percentage', 100);

        $getRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson('/api/company');

        $getRes->assertStatus(200)
            ->assertJsonPath('data.company_name', 'PT Testing Mandiri');
    }

    public function test_job_vacancy_template_generation_and_lifecycle(): void
    {
        $user = User::where('email', 'user@lowker.test')->first();
        $token = $user->createToken('test')->plainTextToken;

        // 1. Preview template endpoint
        $previewRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/vacancies/preview', [
                'company_name' => 'PT Tech Global',
                'position' => 'Fullstack Developer',
                'qualifications' => ['Min 2 years exp', 'Vue & Laravel proficient'],
                'job_description' => ['Build web apps', 'API design'],
                'application_method' => 'email',
                'application_destination' => 'jobs@techglobal.test',
                'application_deadline' => '2026-12-31',
            ]);

        $previewRes->assertStatus(200)
            ->assertJsonStructure(['data' => ['generated_content']]);
        $this->assertStringContainsString('Fullstack Developer', $previewRes->json('data.generated_content'));
        $this->assertStringContainsString('PT Tech Global', $previewRes->json('data.generated_content'));

        // 2. Create vacancy
        $createRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/vacancies', [
                'company_name' => 'PT Tech Global',
                'position' => 'Fullstack Developer',
                'qualifications' => ['Min 2 years exp', 'Vue & Laravel proficient'],
                'job_description' => ['Build web apps', 'API design'],
                'application_method' => 'email',
                'application_destination' => 'jobs@techglobal.test',
                'application_deadline' => '2026-12-31',
                'status' => 'published',
            ]);

        $createRes->assertStatus(201)
            ->assertJson(['success' => true])
            ->assertJsonPath('data.position', 'Fullstack Developer');

        $vacancyId = $createRes->json('data.id');

        // 3. Duplicate vacancy
        $dupRes = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson("/api/vacancies/{$vacancyId}/duplicate");

        $dupRes->assertStatus(201)
            ->assertJsonPath('data.status', 'draft')
            ->assertJsonPath('data.position', 'Fullstack Developer (Copy)');
    }

    public function test_multi_user_isolation_security(): void
    {
        $user1 = User::where('email', 'user@lowker.test')->first();
        $user2 = User::where('email', 'hr@megacorp.test')->first();

        $token1 = $user1->createToken('test1')->plainTextToken;
        $user2Vacancy = JobVacancy::where('user_id', $user2->id)->first();

        // User 1 tries to access User 2's vacancy -> must return 403 Forbidden
        $unauthorizedShow = $this->withHeader('Authorization', "Bearer {$token1}")
            ->getJson("/api/vacancies/{$user2Vacancy->id}");

        $unauthorizedShow->assertStatus(403);

        // User 1 tries to update User 2's vacancy -> must return 403 Forbidden
        $unauthorizedUpdate = $this->withHeader('Authorization', "Bearer {$token1}")
            ->putJson("/api/vacancies/{$user2Vacancy->id}", [
                'position' => 'Hacked Position',
                'qualifications' => ['test'],
                'job_description' => ['test'],
                'application_method' => 'email',
                'application_destination' => 'hack@bad.com',
                'application_deadline' => '2026-12-31',
            ]);

        $unauthorizedUpdate->assertStatus(403);
    }

    public function test_admin_has_full_oversight_and_internal_info_access(): void
    {
        $admin = User::where('email', 'admin@lowker.test')->first();
        $adminToken = $admin->createToken('admin_test')->plainTextToken;

        // Admin dashboard
        $dashboardRes = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/admin/dashboard');

        $dashboardRes->assertStatus(200)
            ->assertJsonStructure(['data' => ['counts', 'sector_stats', 'province_stats', 'monthly_trends']]);

        // Admin inspect company detail with internal PIC contact
        $company = Company::first();
        $companyRes = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson("/api/admin/companies/{$company->id}");

        $companyRes->assertStatus(200)
            ->assertJsonPath('data.pic_name', $company->pic_name)
            ->assertJsonPath('data.pic_contact', $company->pic_contact);

        // Admin list all vacancies
        $vacanciesRes = $this->withHeader('Authorization', "Bearer {$adminToken}")
            ->getJson('/api/admin/vacancies');

        $vacanciesRes->assertStatus(200)
            ->assertJsonStructure(['data' => [['id', 'position', 'company']]]);
    }

    public function test_regular_user_forbidden_from_admin_endpoints(): void
    {
        $regularUser = User::where('email', 'user@lowker.test')->first();
        $userToken = $regularUser->createToken('user_test')->plainTextToken;

        $forbiddenAdminRes = $this->withHeader('Authorization', "Bearer {$userToken}")
            ->getJson('/api/admin/dashboard');

        $forbiddenAdminRes->assertStatus(403);
    }
}
