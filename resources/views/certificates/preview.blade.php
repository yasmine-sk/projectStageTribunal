@php
$content = $content ?? '';
$employee = $employee ?? null;
$certificateType = $certificateType ?? null;
$certificate = $certificate ?? null;
$documentDate = $certificate->formatted_generated_date ?? \Carbon\Carbon::parse($date ?? now())->format('d/m/Y'); // استخدام الـ accessor
$logoPath = asset('images/logo.webp');
$certificateNumber = $certificate->id ?? null;
@endphp

@include('certificates.document', [
    'content' => $content,
    'employee' => $employee,
    'certificateType' => $certificateType,
    'certificate' => $certificate,
    'certificateNumber' => $certificateNumber,
    'documentDate' => $documentDate,
    'logoPath' => $logoPath,
])
