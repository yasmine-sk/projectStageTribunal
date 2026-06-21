@extends('layouts.app')

@section('title', 'عرض الموظف والشواهد')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8">
            <!-- Employee Info Card -->
            <div class="card border-0 shadow-sm mb-4">
                <div class="card-header bg-white border-bottom d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">{{ $employee->nom_complet }}</h5>
                    <a href="{{ route('admin.employees.edit', $employee) }}" class="btn btn-sm btn-warning">
                        <i class="fas fa-edit"></i> تعديل
                    </a>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>رقم التأجير:</strong> {{ $employee->matricule }}</p>
                            <p><strong>CIN:</strong> {{ $employee->cin }}</p>
                            <p><strong>تاريخ الازدياد:</strong> {{ $employee->date_naissance->format('d/m/Y') }}</p>
                            <p><strong>تاريخ التوظيف:</strong> {{ $employee->date_embauche->format('d/m/Y') }}</p>
                            <p><strong>سنوات العمل:</strong> {{ $yearsOfService }} {{ $yearsOfService == 1 ? 'سنة' : 'سنوات' }}</p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>المنصب:</strong> {{ $employee->fonction }}</p>
                            <p><strong>المصلحة:</strong> {{ $employee->service }}</p>
                            <p><strong>السلم:</strong> {{ $employee->grade }}</p>
                            <p><strong>البريد الإلكتروني:</strong> {{ $employee->user?->email ?? 'غير محدد' }}</p>
                            <p><strong>الحالة:</strong>
                                <span class="badge" style="background-color: {{
                                    $employee->statut_administratif == 'مثبت' ? '#198754' :
                                    ($employee->statut_administratif == 'متدرب' ? '#0dcaf0' :
                                    ($employee->statut_administratif == 'عقد' ? '#ffc107' : '#6c757d'))
                                }}">
                                    {{ $employee->statut_administratif }}
                                </span>
                            </p>
                            @if($employee->telephone)
                            <p><strong>الهاتف:</strong> {{ $employee->telephone }}</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <!-- Certificates List -->
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">الشواهد المُنتَجة</h5>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>نوع الشهادة</th>
                                <th>تاريخ الإنشاء</th>
                                <th>الإجراءات</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($certificates as $cert)
                            <tr>
                                <td>{{ $cert->certificateType->name ?? 'نوع غير معروف' }}</td>
                                <td>{{ $cert->created_at?->format('d/m/Y H:i') ?? '--/--/---- --:--' }}</td>
                                <td>
                                    <a href="{{ route('admin.certificates.print', $cert) }}"
                                       class="btn btn-outline-primary btn-sm" target="_blank" title="معاينة">
                                        <i class="fas fa-eye"></i> معاينة
                                    </a>
                                    <a href="{{ route('admin.certificates.download', $cert) }}"
                                       class="btn btn-outline-success btn-sm" title="تحميل">
                                        <i class="fas fa-download"></i> تحميل
                                    </a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="3" class="text-center py-4 text-muted">
                                    لا توجد شواهد لهذا الموظف
                                </td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Sidebar for Certificate Types -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm sticky-top" style="top: 20px;">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">أنواع الشواهد</h5>
                </div>
                <div class="list-group list-group-flush" id="certificatesList">
                    @forelse($certificateTypes as $type)
                        <a href="{{ route('admin.certificates.preview.page', [
        'employee' => $employee->id,
        'certificateType' => $type->id
    ]) }}"
   class="list-group-item list-group-item-action text-end"
   target="_blank">

    <i class="fas fa-eye"></i>
    {{ $type->name }}
</a>
                    @empty
                        <div class="list-group-item text-center text-muted">لا توجد أنواع شواهد</div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Certificate Preview -->
<div class="modal fade" id="certificateModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">معاينة الشهادة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body" id="certificatePreview">
                <!-- Content will be loaded here -->
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                <form id="generateForm" action="{{ route('admin.certificates.generate') }}" method="POST" style="display: inline;">
                    @csrf
                    <input type="hidden" name="employee_id" value="{{ $employee->id }}">
                    <input type="hidden" name="certificate_type_id" id="certificateTypeId">
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-check"></i> إنشاء الشهادة
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<script>
function previewCertificate(employeeId, typeId) {
    window.open(
        `/admin/certificates/preview/${employeeId}/${typeId}`,
        '_blank'
    );
}
    document.getElementById('certificateTypeId').value = typeId;

    fetch('{{ route("admin.certificates.preview") }}', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]')?.content || '{{ csrf_token() }}'
        },
        body: JSON.stringify({
            employee_id: employeeId,
            certificate_type_id: typeId
        })
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('certificatePreview').innerHTML = html;
        new bootstrap.Modal(document.getElementById('certificateModal')).show();
    })
    .catch(error => {
        console.error('Error:', error);
        alert('حدث خطأ في تحميل الشهادة');
    });
}
</script>

<style>
    .sticky-top {
        position: sticky;
        top: 20px;
        z-index: 100;
    }
</style>
@endsection
