<?php

namespace App\Console\Commands;

use App\Models\CertificateType;
use App\Models\Employee;
use App\Models\GeneratedCertificate;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Artisan;

class RecoverCertificates extends Command
{
    protected $signature = 'certificates:recover {--refresh : Update existing certificate content from current templates}';
    protected $description = 'Recreate missing generated_certificates records for all employees and certificate types';

    public function handle(): void
    {
        $employees = Employee::all();
        $types = CertificateType::with('template')->get();

        if ($employees->isEmpty()) {
            $this->warn('No employees found.');
            return;
        }

        if ($types->isEmpty()) {
            $this->warn('No certificate types found.');
            return;
        }

        $this->info("Found {$employees->count()} employees and {$types->count()} certificate types.");

        $created = 0;
        $updated = 0;
        $skipped = 0;
        $refreshExisting = (bool) $this->option('refresh');

        foreach ($employees as $employee) {
            foreach ($types as $type) {
                $certificate = GeneratedCertificate::where('employee_id', $employee->id)
                    ->where('certificate_type_id', $type->id)
                    ->first();

                $content = '[محتوى وهمي]';

                if ($type->template) {
                    $replacements = [
                        '{{nom}}' => $employee->nom_complet,
                        '{{matricule}}' => $employee->matricule,
                        '{{cin}}' => $employee->cin,
                        '{{fonction}}' => $employee->fonction,
                        '{{service}}' => $employee->service,
                        '{{grade}}' => $employee->grade,
                        '{{telephone}}' => $employee->telephone ?? '',
                        '{{statut_administratif}}' => $employee->statut_administratif,
                        '{{date}}' => now()->format('d/m/Y'),
                        '{{date_embauche}}' => optional($employee->date_embauche)->format('d/m/Y'),
                    ];
                    $content = str_replace(
                        array_keys($replacements),
                        array_values($replacements),
                        $type->template->content
                    );
                }

                if ($certificate) {
                    if ($refreshExisting) {
                        $certificate->update(['content' => $content]);
                        $updated++;
                        $this->line("Updated: {$employee->nom_complet} / {$type->name}");
                    } else {
                        $skipped++;
                    }

                    continue;
                }

                GeneratedCertificate::create([
                    'employee_id' => $employee->id,
                    'certificate_type_id' => $type->id,
                    'content' => $content,
                    'generated_at' => now(),
                ]);

                $created++;
                $this->line("Created: {$employee->nom_complet} / {$type->name}");
            }
        }

        $this->newLine();
        $this->info("Done. Created: {$created} | Updated: {$updated} | Skipped: {$skipped}");
    }
}
