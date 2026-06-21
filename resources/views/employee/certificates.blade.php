@extends('layouts.app')

@section('title', 'شهاداتي')

@section('content')
<div class="employee-page">
    <div class="page-heading split">
        <div>
            <h1>شهاداتي</h1>
            <p>جميع الشهادات الخاصة بك.</p>
        </div>
        <a href="{{ route('employee.requests') }}" class="btn btn-success">
            <i class="fas fa-plus"></i> طلب جديد
        </a>
    </div>

    <div class="portal-card mb-4">
        <form method="GET" action="{{ route('employee.certificates') }}" class="certificate-tabs">
            <button type="submit" name="certificate_type_id" value="" class="{{ empty($typeId) ? 'active' : '' }}">الكل</button>
            @foreach($certificateTypes as $type)
                <button type="submit" name="certificate_type_id" value="{{ $type->id }}" class="{{ (string) $typeId === (string) $type->id ? 'active' : '' }}">
                    {{ $type->name }}
                </button>
            @endforeach
        </form>
    </div>

    <div class="portal-card">
        <div class="table-responsive">
            <table class="table employee-table">
                <thead>
                    <tr>
                        <th>نوع الشهادة</th>
                        <th>تاريخ الإنشاء</th>
                        <th>تاريخ الرفع</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($certificates as $certificate)
                    <tr>
                        <td>{{ $certificate->certificateType->name ?? 'شهادة إدارية' }}</td>
                        <td>{{ $certificate->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $certificate->generated_at?->format('d/m/Y H:i') ?? $certificate->created_at?->format('d/m/Y H:i') }}</td>
                        <td><span class="badge-soft success">تم تحميل</span></td>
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
                        <td colspan="5" class="text-center text-muted py-4">لا توجد شواهد مطابقة.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($certificates->hasPages())
            <div class="portal-pagination">
                {{ $certificates->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
