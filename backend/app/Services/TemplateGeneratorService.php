<?php

namespace App\Services;

class TemplateGeneratorService
{
    /**
     * Generate standardized vacancy announcement content.
     *
     * IMPORTANT DESIGN DECISION:
     * Only vacancy-specific template data is accepted. Internal company data
     * such as PIC contact, internal emails, etc., are never included.
     *
     * @param array{
     *     company_name: string,
     *     position: string,
     *     qualifications: array<string>,
     *     job_description: array<string>,
     *     application_method: 'email'|'website',
     *     application_destination: string,
     *     application_deadline: string
     * } $data
     * @return string
     */
    public function generate(array $data): string
    {
        $companyName = trim($data['company_name'] ?? '');
        $position = trim($data['position'] ?? '');
        $qualifications = $data['qualifications'] ?? [];
        $jobDescription = $data['job_description'] ?? [];
        $appMethod = $data['application_method'] ?? 'email';
        $appDestination = trim($data['application_destination'] ?? '');
        $appDeadline = trim($data['application_deadline'] ?? '');

        // Format Qualifications bullet points
        $qualificationsList = '';
        if (is_array($qualifications)) {
            foreach ($qualifications as $qual) {
                $cleaned = trim((string)$qual);
                if (!empty($cleaned)) {
                    $qualificationsList .= "* {$cleaned}\n";
                }
            }
        }
        if (empty($qualificationsList)) {
            $qualificationsList = "* Sesuai kebutuhan posisi\n";
        }

        // Format Job Description bullet points
        $jobDescriptionList = '';
        if (is_array($jobDescription)) {
            foreach ($jobDescription as $desc) {
                $cleaned = trim((string)$desc);
                if (!empty($cleaned)) {
                    $jobDescriptionList .= "* {$cleaned}\n";
                }
            }
        }
        if (empty($jobDescriptionList)) {
            $jobDescriptionList = "* Melaksanakan tugas terkait jabatan\n";
        }

        // Format Deadline date if in YYYY-MM-DD
        $formattedDeadline = $appDeadline;
        if (!empty($appDeadline) && strtotime($appDeadline)) {
            $formattedDeadline = date('d F Y', strtotime($appDeadline));
        }

        $template = "## [NAMA PERUSAHAAN]\n\n";
        $template .= "### [JABATAN / POSISI]\n\n";
        $template .= "**Kualifikasi**\n";
        $template .= "[KUALIFIKASI_LIST]\n";
        $template .= "**Job Description**\n";
        $template .= "[JOBDESC_LIST]\n";
        $template .= "**Cara Melamar**\n";
        $template .= "Kirimkan lamaran melalui:\n";
        $template .= "[TUJUAN_LAMARAN]\n\n";
        $template .= "**Batas Akhir Pengiriman Lamaran**\n";
        $template .= "[BATAS_WAKTU]";

        $output = str_replace(
            [
                '[NAMA PERUSAHAAN]',
                '[JABATAN / POSISI]',
                "[KUALIFIKASI_LIST]\n",
                "[JOBDESC_LIST]\n",
                '[TUJUAN_LAMARAN]',
                '[BATAS_WAKTU]',
            ],
            [
                $companyName,
                $position,
                $qualificationsList,
                $jobDescriptionList,
                $appDestination,
                $formattedDeadline ?: $appDeadline,
            ],
            $template
        );

        return $output;
    }
}
