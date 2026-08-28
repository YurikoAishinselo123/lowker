<?php

namespace Database\Seeders;

use App\Models\Company;
use App\Models\CompanySector;
use App\Models\JobVacancy;
use App\Models\Province;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Seed Master Data
        $this->call([
            ProvinceSeeder::class,
            CompanySectorSeeder::class,
        ]);

        $dki = Province::where('name', 'DKI Jakarta')->first() ?? Province::first();
        $jabar = Province::where('name', 'Jawa Barat')->first() ?? Province::first();
        $itSector = CompanySector::where('name', 'Information Technology')->first() ?? CompanySector::first();
        $financeSector = CompanySector::where('name', 'Finance & Banking')->first() ?? CompanySector::first();

        // 2. Admin User
        $admin = User::firstOrCreate(
            ['email' => 'admin@lowker.test'],
            [
                'name' => 'Admin Lowker',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'status' => 'active',
            ]
        );

        // 3. Demo User 1
        $user1 = User::firstOrCreate(
            ['email' => 'user@lowker.test'],
            [
                'name' => 'John Doe',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
            ]
        );

        $company1 = Company::firstOrCreate(
            ['user_id' => $user1->id],
            [
                'company_name' => 'PT Nusantara Digital Inovasi',
                'company_email' => 'recruitment@nusantaradigital.id',
                'pic_name' => 'Budi Santoso',
                'pic_position' => 'Head of HR',
                'pic_contact' => '081234567890',
                'province_id' => $dki->id,
                'company_sector_id' => $itSector->id,
                'job_vacancy_count' => 3,
                'application_method' => 'email',
                'application_destination' => 'career@nusantaradigital.id',
            ]
        );

        // Vacancy 1
        $frontendTemplate = "## PT Nusantara Digital Inovasi\n\n### Frontend Developer (Vue.js)\n\n**Kualifikasi**\n* Pendidikan minimal S1 Teknik Informatika / Sistem Informasi\n* Menguasai Vue.js 3, TypeScript, dan Tailwind CSS\n* Memahami REST API dan state management Pinia\n* Mampu bekerja secara remote maupun kolaborasi tim\n\n**Job Description**\n* Mengembangkan dan memelihara aplikasi web modern berbasis Vue 3\n* Mengintegrasikan frontend dengan RESTful API backend\n* Berkolaborasi dengan UI/UX designer untuk implementasi antarmuka responsif\n* Menulis kode yang bersih, modular, dan terdokumentasi dengan baik\n\n**Cara Melamar**\nKirimkan lamaran melalui:\ncareer@nusantaradigital.id\n\n**Batas Akhir Pengiriman Lamaran**\n2026-09-30";

        JobVacancy::firstOrCreate(
            [
                'company_id' => $company1->id,
                'position' => 'Frontend Developer (Vue.js)',
            ],
            [
                'user_id' => $user1->id,
                'qualifications' => [
                    'Pendidikan minimal S1 Teknik Informatika / Sistem Informasi',
                    'Menguasai Vue.js 3, TypeScript, dan Tailwind CSS',
                    'Memahami REST API dan state management Pinia',
                    'Mampu bekerja secara remote maupun kolaborasi tim',
                ],
                'job_description' => [
                    'Mengembangkan dan memelihara aplikasi web modern berbasis Vue 3',
                    'Mengintegrasikan frontend dengan RESTful API backend',
                    'Berkolaborasi dengan UI/UX designer untuk implementasi antarmuka responsif',
                    'Menulis kode yang bersih, modular, dan terdokumentasi dengan baik',
                ],
                'application_method' => 'email',
                'application_destination' => 'career@nusantaradigital.id',
                'application_deadline' => '2026-09-30',
                'generated_content' => $frontendTemplate,
                'status' => 'published',
            ]
        );

        // Vacancy 2
        $backendTemplate = "## PT Nusantara Digital Inovasi\n\n### Backend Engineer (PHP / Laravel)\n\n**Kualifikasi**\n* Pengalaman minimal 2 tahun dengan framework Laravel\n* Menguasai relasional database MySQL & PostgreSQL\n* Memahami implementasi REST API, Sanctum, dan Clean Architecture\n* Mampu menggunakan Git dan Docker untuk workflow pengembangan\n\n**Job Description**\n* Merancang dan mengimplementasikan RESTful API untuk frontend web dan mobile\n* Mengoptimalkan performa database query dan caching\n* Menjaga keamanan data dan otorisasi role-based sistem\n* Melakukan unit testing dan code review berkala\n\n**Cara Melamar**\nKirimkan lamaran melalui:\ncareer@nusantaradigital.id\n\n**Batas Akhir Pengiriman Lamaran**\n2026-10-15";

        JobVacancy::firstOrCreate(
            [
                'company_id' => $company1->id,
                'position' => 'Backend Engineer (PHP / Laravel)',
            ],
            [
                'user_id' => $user1->id,
                'qualifications' => [
                    'Pengalaman minimal 2 tahun dengan framework Laravel',
                    'Menguasai relasional database MySQL & PostgreSQL',
                    'Memahami implementasi REST API, Sanctum, dan Clean Architecture',
                    'Mampu menggunakan Git dan Docker untuk workflow pengembangan',
                ],
                'job_description' => [
                    'Merancang dan mengimplementasikan RESTful API untuk frontend web dan mobile',
                    'Mengoptimalkan performa database query dan caching',
                    'Menjaga keamanan data dan otorisasi role-based sistem',
                    'Melakukan unit testing dan code review berkala',
                ],
                'application_method' => 'email',
                'application_destination' => 'career@nusantaradigital.id',
                'application_deadline' => '2026-10-15',
                'generated_content' => $backendTemplate,
                'status' => 'published',
            ]
        );

        // 4. Demo User 2
        $user2 = User::firstOrCreate(
            ['email' => 'hr@megacorp.test'],
            [
                'name' => 'Siti Rahma',
                'password' => Hash::make('password'),
                'role' => 'user',
                'status' => 'active',
            ]
        );

        $company2 = Company::firstOrCreate(
            ['user_id' => $user2->id],
            [
                'company_name' => 'PT Mega Surya Abadi',
                'company_email' => 'hrd@megasurya.co.id',
                'pic_name' => 'Siti Rahma',
                'pic_position' => 'HR Manager',
                'pic_contact' => '082199887766',
                'province_id' => $jabar->id,
                'company_sector_id' => $financeSector->id,
                'job_vacancy_count' => 1,
                'application_method' => 'website',
                'application_destination' => 'https://megasurya.co.id/careers',
            ]
        );

        $financeTemplate = "## PT Mega Surya Abadi\n\n### Financial Analyst\n\n**Kualifikasi**\n* Minimal S1 Akuntansi / Keuangan / Manajemen\n* Pengalaman kerja 1-2 tahun di bidang financial modelling\n* Mahir mengoperasikan Microsoft Excel tingkat lanjut\n\n**Job Description**\n* Membuat laporan analisis kinerja keuangan bulanan\n* Melakukan forecast pendapatan dan estimasi biaya operasional\n* Menyajikan rekomendasi strategis kepada manajemen keuangan\n\n**Cara Melamar**\nKirimkan lamaran melalui:\nhttps://megasurya.co.id/careers\n\n**Batas Akhir Pengiriman Lamaran**\n2026-11-01";

        JobVacancy::firstOrCreate(
            [
                'company_id' => $company2->id,
                'position' => 'Financial Analyst',
            ],
            [
                'user_id' => $user2->id,
                'qualifications' => [
                    'Minimal S1 Akuntansi / Keuangan / Manajemen',
                    'Pengalaman kerja 1-2 tahun di bidang financial modelling',
                    'Mahir mengoperasikan Microsoft Excel tingkat lanjut',
                ],
                'job_description' => [
                    'Membuat laporan analisis kinerja keuangan bulanan',
                    'Melakukan forecast pendapatan dan estimasi biaya operasional',
                    'Menyajikan rekomendasi strategis kepada manajemen keuangan',
                ],
                'application_method' => 'website',
                'application_destination' => 'https://megasurya.co.id/careers',
                'application_deadline' => '2026-11-01',
                'generated_content' => $financeTemplate,
                'status' => 'draft',
            ]
        );
    }
}
