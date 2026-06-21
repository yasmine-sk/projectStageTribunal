<?php

namespace App\Http\Controllers;

use App\Models\CertificateType;
use App\Models\Employee;
use App\Models\GeneratedCertificate;
use App\Models\Setting;
use Illuminate\Http\Request;

class CertificateController extends Controller
{
    public function index(Request $request)
    {
        $query = GeneratedCertificate::with(['employee', 'certificateType'])->latest();

        if ($search = $request->input('search')) {
            $query->whereHas('employee', function ($q) use ($search) {
                $q->where('nom_complet', 'LIKE', "%{$search}%")
                  ->orWhere('matricule', 'LIKE', "%{$search}%");
            });
        }

        if ($typeId = $request->input('certificate_type_id')) {
            $query->where('certificate_type_id', $typeId);
        }

        $certificates = $query->paginate(20)->withQueryString();
        $certificateTypes = CertificateType::orderBy('name')->get();

        return view('certificates.index', compact('certificates', 'certificateTypes'));
    }

    public function preview(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'certificate_type_id' => 'required|exists:certificate_types,id',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $certificateType = CertificateType::findOrFail($request->certificate_type_id);
        $template = $certificateType->template;

        if (!$template) {
            return back()->with('error', 'Ù„Ø§ ØªÙˆØ¬Ø¯ Ù‚Ø§Ù„Ø¨ Ù„Ù‡Ø°Ø§ Ø§Ù„Ù†ÙˆØ¹ Ù…Ù† Ø§Ù„Ø´Ù‡Ø§Ø¯Ø§Øª');
        }

        $content = $this->replacePlaceholders($template->content, $employee);

        return view('certificates.preview', compact('content', 'employee', 'certificateType'));
    }

    public function generate(Request $request)
    {
        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'certificate_type_id' => 'required|exists:certificate_types,id',
        ]);

        $employee = Employee::findOrFail($request->employee_id);
        $certificateType = CertificateType::findOrFail($request->certificate_type_id);
        $template = $certificateType->template;

        if (!$template) {
            return back()->with('error', 'Ù„Ø§ ØªÙˆØ¬Ø¯ Ù‚Ø§Ù„Ø¨ Ù„Ù‡Ø°Ø§ Ø§Ù„Ù†ÙˆØ¹ Ù…Ù† Ø§Ù„Ø´Ù‡Ø§Ø¯Ø§Øª');
        }

        $content = $this->replacePlaceholders($template->content, $employee);

        $certificate = GeneratedCertificate::create([
            'employee_id' => $employee->id,
            'certificate_type_id' => $certificateType->id,
            'content' => $content,
            'generated_at' => now(),
        ]);

        return redirect()->route('admin.certificates.download', $certificate->id)
                       ->with('success', 'ØªÙ… Ø¥Ù†Ø´Ø§Ø¡ Ø§Ù„Ø´Ù‡Ø§Ø¯Ø© Ø¨Ù†Ø¬Ø§Ø­');
    }

    public function download(GeneratedCertificate $certificate)
    {
        $html = view('certificates.pdf', compact('certificate'))->render();

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
                      ->setPaper('a4', 'portrait')
                      ->setOption('enable_html5_parser', true)
                      ->setOption('isHtml5ParserEnabled', true);

            return $pdf->download('certificate_' . $certificate->employee->matricule . '.pdf');
        }

        return response($html)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="certificate_' . $certificate->employee->matricule . '.html"');
    }

    public function print(GeneratedCertificate $certificate)
    {
        return view('certificates.print', compact('certificate'));
    }

    public function previewPage(Employee $employee, CertificateType $certificateType)
    {
        $template = $certificateType->template;

        if (!$template) {
            abort(404, 'Ù„Ø§ ØªÙˆØ¬Ø¯ Ù‚Ø§Ù„Ø¨ Ù„Ù‡Ø°Ø§ Ø§Ù„Ù†ÙˆØ¹ Ù…Ù† Ø§Ù„Ø´Ù‡Ø§Ø¯Ø§Øª');
        }

        $content = $this->replacePlaceholders($template->content, $employee);
        $certificate = null;
        $documentDate = now()->format('d/m/Y');

        return view('certificates.document_page', compact('content', 'employee', 'certificateType', 'certificate', 'documentDate'));
    }

    private function replacePlaceholders($template, Employee $employee)
    {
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
            '{{date_embauche}}' => $employee->date_embauche ? \Carbon\Carbon::parse($employee->date_embauche)->format('d/m/Y') : '',
            '{{court_name}}' => Setting::get('court_name', 'Ø³ÙŠØ¯ÙŠ Ù‚Ø§Ø³Ù…'),
            '{{chief_name}}' => Setting::get('chief_name', 'Ø±Ø¦ÙŠØ³ ÙƒØªØ§Ø¨Ø© Ø§Ù„Ø¶Ø¨Ø·'),
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $template);
    }
}
