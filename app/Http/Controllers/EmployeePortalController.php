<?php

namespace App\Http\Controllers;

use App\Models\CertificateType;
use App\Models\Employee;
use App\Models\GeneratedCertificate;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class EmployeePortalController extends Controller
{
    public function dashboard()
    {
        $employee = $this->currentEmployee();
        $certificates = $employee->generatedCertificates()
            ->with('certificateType')
            ->latest()
            ->take(5)
            ->get();

        $stats = [
            'certificates' => $employee->generatedCertificates()->count(),
            'years_of_service' => (int) Carbon::parse($employee->date_embauche)->diffInYears(now()),
            'pending_requests' => $employee->absenceRequests()->where('status', 'pending')->count(),
        ];

        return view('employee.dashboard', compact('employee', 'certificates', 'stats'));
    }

    public function profile()
    {
        $employee = $this->currentEmployee();
        $yearsOfService = (int) Carbon::parse($employee->date_embauche)->diffInYears(now());

        return view('employee.profile', compact('employee', 'yearsOfService'));
    }

    public function certificates(Request $request)
    {
        $employee = $this->currentEmployee();
        $query = $employee->generatedCertificates()
            ->with('certificateType')
            ->latest();

        if ($typeId = $request->input('certificate_type_id')) {
            $query->where('certificate_type_id', $typeId);
        }

        $certificates = $query->paginate(10)->withQueryString();
        $certificateTypes = CertificateType::orderBy('name')->get();

        return view('employee.certificates', compact('employee', 'certificates', 'certificateTypes', 'typeId'));
    }

    public function printCertificate(GeneratedCertificate $certificate)
    {
        $this->authorizeEmployeeCertificate($certificate);

        return view('certificates.print', compact('certificate'));
    }

    public function downloadCertificate(GeneratedCertificate $certificate)
    {
        $this->authorizeEmployeeCertificate($certificate);

        return $this->downloadCertificateDocument($certificate);
    }

    public function requests(Request $request)
    {
        $employee = $this->currentEmployee();
        $status = $request->input('status');
        $query = $employee->absenceRequests()->latest();

        if (in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        } else {
            $status = null;
        }

        $requests = $query->paginate(10)->withQueryString();

        return view('employee.requests', compact('employee', 'requests', 'status'));
    }

    public function storeRequest(Request $request)
    {
        $employee = $this->currentEmployee();

        $validated = $request->validate([
            'duration' => 'required|string|max:100',
            'start_date' => 'required|date|after_or_equal:today',
            'reason' => 'required|string|max:1000',
        ]);

        $employee->absenceRequests()->create($validated);

        return redirect()
            ->route('employee.requests')
            ->with('success', 'تم إرسال الطلب بنجاح');
    }

    public function notifications()
    {
        $employee = $this->currentEmployee();
        $recentRequests = $employee->absenceRequests()->latest()->take(5)->get();
        $recentCertificates = $employee->generatedCertificates()->with('certificateType')->latest()->take(5)->get();

        return view('employee.notifications', compact('employee', 'recentRequests', 'recentCertificates'));
    }

    private function currentEmployee(): Employee
    {
        $employee = Auth::user()->employee;

        if (! $employee) {
            abort(403, 'لا يوجد ملف موظف مرتبط بهذا الحساب');
        }

        return $employee;
    }

    private function authorizeEmployeeCertificate(GeneratedCertificate $certificate): void
    {
        abort_unless($certificate->employee_id === $this->currentEmployee()->id, 403);
    }

    private function downloadCertificateDocument(GeneratedCertificate $certificate)
    {
        $html = view('certificates.pdf', compact('certificate'))->render();
        $fileName = 'certificate_' . $certificate->employee->matricule;

        if (class_exists(\Barryvdh\DomPDF\Facade\Pdf::class)) {
            $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html)
                ->setPaper('a4', 'portrait')
                ->setOption('enable_html5_parser', true)
                ->setOption('isHtml5ParserEnabled', true);

            return $pdf->download($fileName . '.pdf');
        }

        return response($html)
            ->header('Content-Type', 'text/html; charset=UTF-8')
            ->header('Content-Disposition', 'attachment; filename="' . $fileName . '.html"');
    }
}
