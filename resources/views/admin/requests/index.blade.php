@extends('layouts.app')

@section('title', 'طلبات الموظفين')

@section('content')
<div class="container-fluid py-4">
    <div class="row mb-4">
        <div class="col-md-8">
            <h1 class="h3 mb-1">طلبات الموظفين</h1>
            <p class="text-muted mb-0">متابعة طلبات الإجازة وتحديث حالتها.</p>
        </div>
    </div>

    <div class="row g-3 mb-4">
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <span class="text-muted">جميع الطلبات</span>
                    <h3 class="mb-0">{{ $counts['all'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <span class="text-muted">قيد المعالجة</span>
                    <h3 class="mb-0 text-warning">{{ $counts['pending'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <span class="text-muted">مقبولة</span>
                    <h3 class="mb-0 text-success">{{ $counts['approved'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card shadow-sm border-0">
                <div class="card-body">
                    <span class="text-muted">مرفوضة</span>
                    <h3 class="mb-0 text-danger">{{ $counts['rejected'] }}</h3>
                </div>
            </div>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="card-body">
            <form action="{{ route('admin.requests.index') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label for="search" class="form-label">بحث</label>
                    <input type="text"
                           class="form-control"
                           id="search"
                           name="search"
                           value="{{ $search }}"
                           placeholder="ابحث باسم الموظف، رقم التأجير أو CIN">
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100">
                        <i class="fas fa-search"></i> بحث
                    </button>
                </div>
            </form>
        </div>
    </div>

    <div class="card border-0 shadow-sm mb-4">
        <div class="request-tabs">
            <a href="{{ route('admin.requests.index', ['search' => $search]) }}" class="{{ empty($status) ? 'active' : '' }}">الكل</a>
            <a href="{{ route('admin.requests.index', ['status' => 'pending', 'search' => $search]) }}" class="{{ $status === 'pending' ? 'active' : '' }}">قيد المعالجة</a>
            <a href="{{ route('admin.requests.index', ['status' => 'approved', 'search' => $search]) }}" class="{{ $status === 'approved' ? 'active' : '' }}">مقبولة</a>
            <a href="{{ route('admin.requests.index', ['status' => 'rejected', 'search' => $search]) }}" class="{{ $status === 'rejected' ? 'active' : '' }}">مرفوضة</a>
        </div>
    </div>

    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover employee-table mb-0">
                <thead>
                    <tr>
                        <th>الموظف</th>
                        <th>رقم التأجير</th>
                        <th>تاريخ الطلب</th>
                        <th>تاريخ البداية</th>
                        <th>المدة</th>
                        <th>السبب</th>
                        <th>الحالة</th>
                        <th>الإجراءات</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($requests as $requestItem)
                    <tr>
                        <td>{{ $requestItem->employee?->nom_complet ?? 'موظف محذوف' }}</td>
                        <td>{{ $requestItem->employee?->matricule ?? '-' }}</td>
                        <td>{{ $requestItem->created_at?->format('d/m/Y H:i') }}</td>
                        <td>{{ $requestItem->start_date?->format('d/m/Y') }}</td>
                        <td>{{ $requestItem->duration }}</td>
                        <td class="text-wrap" style="min-width: 220px;">{{ $requestItem->reason }}</td>
                        <td>
                            <span class="badge-soft {{ $requestItem->status === 'approved' ? 'success' : ($requestItem->status === 'rejected' ? 'danger' : 'warning') }}">
                                {{ $requestItem->status === 'approved' ? 'مقبولة' : ($requestItem->status === 'rejected' ? 'مرفوضة' : 'قيد المعالجة') }}
                            </span>
                        </td>
                        <td>
                            <div class="d-flex gap-2">
                                <form action="{{ route('admin.requests.update', $requestItem) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="approved">
                                    <button type="submit" class="btn btn-success btn-sm" {{ $requestItem->status === 'approved' ? 'disabled' : '' }}>
                                        <i class="fas fa-check"></i> قبول
                                    </button>
                                </form>
                                <form action="{{ route('admin.requests.update', $requestItem) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="rejected">
                                    <button type="submit" class="btn btn-danger btn-sm" {{ $requestItem->status === 'rejected' ? 'disabled' : '' }}>
                                        <i class="fas fa-times"></i> رفض
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted py-4">لا توجد طلبات حاليا.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($requests->hasPages())
            <div class="card-footer bg-light border-top">
                {{ $requests->links() }}
            </div>
        @endif
    </div>
</div>
@endsection
