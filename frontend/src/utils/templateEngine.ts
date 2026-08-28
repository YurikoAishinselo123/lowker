import type { VacancyTemplateData } from '../types';

/**
 * Standardized Vacancy Template Engine.
 * Generates clean, consistent markdown-formatted vacancy text from input fields.
 *
 * NOTE: Strictly accepts only VacancyTemplateData. Internal company details
 * (PIC name, phone, private email, etc.) are excluded by design.
 */
export function generateVacancyTemplate(data: VacancyTemplateData): string {
  const company = data.companyName.trim() || '[NAMA PERUSAHAAN]';
  const pos = data.position.trim() || '[JABATAN / POSISI]';

  // Format Qualifications
  const validQuals = data.qualifications
    .map((q) => q.trim())
    .filter((q) => q.length > 0);
  const qualText =
    validQuals.length > 0
      ? validQuals.map((q) => `* ${q}`).join('\n')
      : '* [KUALIFIKASI 1]\n* [KUALIFIKASI 2]\n* [KUALIFIKASI 3]';

  // Format Job Descriptions
  const validDescs = data.jobDescription
    .map((d) => d.trim())
    .filter((d) => d.length > 0);
  const descText =
    validDescs.length > 0
      ? validDescs.map((d) => `* ${d}`).join('\n')
      : '* [JOBDESC 1]\n* [JOBDESC 2]\n* [JOBDESC 3]';

  // Destination
  const destination = data.applicationDestination.trim() || '[EMAIL / WEBSITE]';

  // Deadline formatting
  let deadlineText = data.applicationDeadline.trim();
  if (deadlineText) {
    try {
      const d = new Date(deadlineText);
      if (!isNaN(d.getTime())) {
        deadlineText = d.toLocaleDateString('id-ID', {
          day: 'numeric',
          month: 'long',
          year: 'numeric',
        });
      }
    } catch {
      // Keep as-is
    }
  } else {
    deadlineText = '[TANGGAL]';
  }

  return `## ${company}

### ${pos}

**Kualifikasi**
${qualText}

**Job Description**
${descText}

**Cara Melamar**
Kirimkan lamaran melalui:
${destination}

**Batas Akhir Pengiriman Lamaran**
${deadlineText}`;
}
