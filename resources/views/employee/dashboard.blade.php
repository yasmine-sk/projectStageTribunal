@extends('layouts.app')

@section('title', 'لوحة تحكم الموظف')

@section('content')
<div class="employee-page">
    <div class="page-heading">
        <div>
            <h1>مرحبا بك، {{ $employee->nom_complet }}</h1>
            <p>هذا هو ملخص ملفك الإداري والشواهد الخاصة بك.</p>
        </div>
    </div>

    <div class="employee-stats">
        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-award"></i></span>
            <strong>{{ $stats['certificates'] }}</strong>
            <span>عدد الشواهد</span>
        </div>
        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-briefcase"></i></span>
            <strong>{{ $stats['years_of_service'] }}</strong>
            <span>سنوات العمل</span>
        </div>
        <div class="stat-card">
            <span class="stat-icon"><i class="fas fa-file-lines"></i></span>
            <strong>{{ $stats['pending_requests'] }}</strong>
            <span>طلبات قيد المعالجة</span>
        </div>
    </div>

    <div class="portal-card mt-4">
        <div class="portal-card-header">
            <h2>الشهادات الأخيرة</h2>
            <a href="{{ route('employee.certificates') }}" class="btn btn-outline-success btn-sm">عرض الكل</a>
        </div>
        <div class="table-responsive">
            <table class="table employee-table">
                <thead>
                    <tr>
                        <th>نوع الشهادة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certificates as $certificate)
                    <tr>
                        <td>{{ $certificate->certificateType->name ?? 'شهادة إدارية' }}</td>
                        <td>{{ $certificate->generated_at?->format('d/m/Y H:i') ?? $certificate->created_at?->format('d/m/Y H:i') }}</td>
                        <td><span class="badge-soft success">جاهزة للتحميل</span></td>
                        <td>
                            <a href="{{ route('employee.certificates.print', $certificate) }}" class="icon-action" title="معاينة" target="_blank">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('employee.certificates.download', $certificate) }}" class="icon-action" title="تحميل">
                                <i class="fas fa-download"></i>
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">لا توجد شواهد بعد.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
