@extends('layouts.app')

@section('title', 'الإشعارات')

@section('content')
<div class="employee-page">
    <div class="page-heading">
        <div>
            <h1>الإشعارات</h1>
            <p>آخر المستجدات المرتبطة بملفك.</p>
        </div>
    </div>

    <div class="portal-card">
        <div class="notification-list">
            @forelse($recentCertificates as $certificate)
                <div class="notification-item">
                    <span class="notification-icon success"><i class="fas fa-award"></i></span>
                    <div>
                        <h2>شهادة جديدة جاهزة</h2>
                        <p>{{ $certificate->certificateType->name ?? 'شهادة إدارية' }} - {{ $certificate->created_at?->format('d/m/Y H:i') }}</p>
                    </div>
                </div>
            @empty
            @endforelse

            @forelse($recentRequests as $requestItem)
                <div class="notification-item">
                    <span class="notification-icon {{ $requestItem->status === 'approved' ? 'success' : ($requestItem->status === 'rejected' ? 'danger' : 'warning') }}">
                        <i class="fas fa-file-alt"></i>
                    </span>
                    <div>
                        <h2>تحديث طلب إجازة</h2>
                        <p>
                            الحالة:
                            {{ $requestItem->status === 'approved' ? 'مقبولة' : ($requestItem->status === 'rejected' ? 'مرفوضة' : 'قيد المعالجة') }}
                            - {{ $requestItem->updated_at?->format('d/m/Y H:i') }}
                        </p>
                    </div>
                </div>
            @empty
            @endforelse

            @if($recentCertificates->isEmpty() && $recentRequests->isEmpty())
                <div class="text-center text-muted py-4">لا توجد إشعارات حاليا.</div>
            @endif
        </div>
    </div>
</div>
@endsection
