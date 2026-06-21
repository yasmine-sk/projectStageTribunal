@extends('layouts.app')

@section('title', 'معاينة الشهادة')

@section('content')
<div class="container-fluid py-4">
    <div class="no-print" style="text-align: center; margin-bottom: 20px;">
        <a href="#" onclick="window.print(); return false;" class="btn btn-primary">
            <i class="fas fa-print"></i> طباعة
        </a>
        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">رجوع</a>
    </div>

    @include('certificates.document', [
        'content' => $content,
        'employee' => $employee,
        'certificateType' => $certificateType,
        'certificate' => $certificate,
    'documentDate' => $certificate->formatted_generated_date ?? $documentDate, // استخدام الـ accessor
        'logoPath' => asset('images/logo.webp'),
    ])
</div>
@endsection
