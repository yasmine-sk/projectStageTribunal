@extends('layouts.app')

@section('title', 'طلباتي')

@section('content')
<div class="employee-page">
    <div class="page-heading">
        <div>
            <h1>طلباتي</h1>
            <p>جميع طلباتك وحالتها.</p>
        </div>
    </div>

    <div class="portal-card mb-4">
        <div class="portal-card-header">
            <h2>إرسال طلب إجازة</h2>
        </div>
        <form action="{{ route('employee.requests.store') }}" method="POST" class="row g-3">
            @csrf
            <div class="col-md-3">
                <label class="form-label" for="duration">المدة</label>
                <input class="form-control @error('duration') is-invalid @enderror" id="duration" name="duration" value="{{ old('duration') }}" placeholder="مثلا: 5 أيام" required>
                @error('duration')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-3">
                <label class="form-label" for="start_date">تاريخ البداية</label>
                <input type="date" class="form-control @error('start_date') is-invalid @enderror" id="start_date" name="start_date" value="{{ old('start_date') }}" required>
                @error('start_date')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-4">
                <label class="form-label" for="reason">السبب</label>
                <input class="form-control @error('reason') is-invalid @enderror" id="reason" name="reason" value="{{ old('reason') }}" required>
                @error('reason')<div class="invalid-feedback">{{ $message }}</div>@enderror
            </div>
            <div class="col-md-2 d-flex align-items-end">
                <button class="btn btn-success w-100" type="submit">
                    <i class="fas fa-paper-plane"></i> إرسال
                </button>
            </div>
        </form>
    </div>

    <div class="portal-card">
        <div class="request-tabs">
            <a href="{{ route('employee.requests') }}" class="{{ empty($status) ? 'active' : '' }}">الكل</a>
            <a href="{{ route('employee.requests', ['status' => 'pending']) }}" class="{{ $status === 'pending' ? 'active' : '' }}">قيد المعالجة</a>
            <a href="{{ route('employee.requests', ['status' => 'approved']) }}" class="{{ $status === 'approved' ? 'active' : '' }}">مقبولة</a>
            <a href="{{ route('employee.requests', ['status' => 'rejected']) }}" class="{{ $status === 'rejected' ? 'active' : '' }}">مرفوضة</a>
        </div>
        <div class="table-responsive">
            <table class="table employee-table">
                <thead>
                    <tr>
                        <th>نوع الطلب</th>
                        <th>تاريخ الطلب</th>
                        <th>الوصف</th>
                        <th>الحالة</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $requestItem)
                    <tr>
                        <td>طلب إجازة</td>
                        <td>{{ $requestItem->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $requestItem->duration }} ابتداء من {{ $requestItem->start_date?->format('d/m/Y') }} - {{ $requestItem->reason }}</td>
                        <td>
                            <span class="badge-soft {{ $requestItem->status === 'approved' ? 'success' : ($requestItem->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ $requestItem->status === 'approved' ? 'مقبولة' : ($requestItem->status === 'rejected' ? 'مرفوضة' : 'قيد المعالجة') }}
                            </span>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-muted py-4">لا توجد طلبات بعد.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="portal-pagination">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
