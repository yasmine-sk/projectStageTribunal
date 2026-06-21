@extends('layouts.app')

@section('title', 'تعديل موظف')

@section('content')
<div class="container-fluid py-4">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-bottom">
                    <h5 class="mb-0">تعديل بيانات الموظف</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('admin.employees.update', $employee) }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        @method('PUT')

                        <div class="border rounded p-3 mb-4 bg-light">
                            <h6 class="mb-3 text-success">
                                <i class="fas fa-key"></i> حساب الدخول للموظف
                            </h6>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="email" class="form-label">البريد الإلكتروني</label>
                                        <input type="email" class="form-control @error('email') is-invalid @enderror"
                                               id="email" name="email" value="{{ old('email', $employee->user?->email) }}" required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">كلمة المرور الجديدة</label>
                                        <input type="text" class="form-control @error('password') is-invalid @enderror"
                                               id="password" name="password" value="{{ old('password') }}">
                                        <div class="form-text">اتركها فارغة إذا لم ترغب في تغيير كلمة المرور.</div>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="photo" class="form-label">صورة الموظف</label>
                                    <input type="file"
                                           class="form-control @error('photo') is-invalid @enderror"
                                           id="photo"
                                           name="photo"
                                           accept="image/png,image/jpeg,image/jpg,image/webp">
                                    <div class="form-text">اتركها فارغة إذا لم ترغب في تغيير الصورة.</div>
                                    @error('photo')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="nom_complet" class="form-label">الاسم الكامل بالعربية</label>
                                    <input type="text" class="form-control @error('nom_complet') is-invalid @enderror" 
                                           id="nom_complet" name="nom_complet" value="{{ old('nom_complet', $employee->nom_complet) }}" required>
                                    @error('nom_complet')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="matricule" class="form-label">رقم التأجير</label>
                                    <input type="text" class="form-control @error('matricule') is-invalid @enderror" 
                                           id="matricule" name="matricule" value="{{ old('matricule', $employee->matricule) }}" required>
                                    @error('matricule')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="cin" class="form-label">CIN</label>
                                    <input type="text" class="form-control @error('cin') is-invalid @enderror" 
                                           id="cin" name="cin" value="{{ old('cin', $employee->cin) }}" required>
                                    @error('cin')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="telephone" class="form-label">الهاتف</label>
                                    <input type="tel" class="form-control @error('telephone') is-invalid @enderror" 
                                           id="telephone" name="telephone" value="{{ old('telephone', $employee->telephone) }}">
                                    @error('telephone')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_naissance" class="form-label">تاريخ الازدياد</label>
                                    <input type="date" class="form-control @error('date_naissance') is-invalid @enderror" 
                                           id="date_naissance" name="date_naissance" value="{{ old('date_naissance', $employee->date_naissance?->format('Y-m-d')) }}" required>
                                    @error('date_naissance')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="date_embauche" class="form-label">تاريخ التوظيف</label>
                                    <input type="date" class="form-control @error('date_embauche') is-invalid @enderror" 
                                           id="date_embauche" name="date_embauche" value="{{ old('date_embauche', $employee->date_embauche?->format('Y-m-d')) }}" required>
                                    @error('date_embauche')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="fonction" class="form-label">المنصب</label>
                                    <input type="text" class="form-control @error('fonction') is-invalid @enderror" 
                                           id="fonction" name="fonction" value="{{ old('fonction', $employee->fonction) }}" required>
                                    @error('fonction')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="service" class="form-label">المصلحة</label>
                                    <input type="text" class="form-control @error('service') is-invalid @enderror" 
                                           id="service" name="service" value="{{ old('service', $employee->service) }}" required>
                                    @error('service')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="grade" class="form-label">السلم</label>
                                    <input type="text" class="form-control @error('grade') is-invalid @enderror" 
                                           id="grade" name="grade" value="{{ old('grade', $employee->grade) }}" required>
                                    @error('grade')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="statut_administratif" class="form-label">الحالة الإدارية</label>
                                    <select class="form-select @error('statut_administratif') is-invalid @enderror" 
                                            id="statut_administratif" name="statut_administratif" required>
                                        <option value="">اختر الحالة</option>
                                        <option value="مثبت" {{ old('statut_administratif', $employee->statut_administratif) == 'مثبت' ? 'selected' : '' }}>مثبت</option>
                                        <option value="متدرب" {{ old('statut_administratif', $employee->statut_administratif) == 'متدرب' ? 'selected' : '' }}>متدرب</option>
                                        <option value="عقد" {{ old('statut_administratif', $employee->statut_administratif) == 'عقد' ? 'selected' : '' }}>عقد</option>
                                        <option value="متقاعد" {{ old('statut_administratif', $employee->statut_administratif) == 'متقاعد' ? 'selected' : '' }}>متقاعد</option>
                                    </select>
                                    @error('statut_administratif')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> تحديث
                            </button>
                            <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                                <i class="fas fa-times"></i> إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
