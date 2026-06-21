@extends('layouts.app')

@section('title', 'الملف الشخصي')

@section('content')
@php
    $photoPath = $employee->photo && file_exists(public_path('images/employees/' . $employee->photo))
        ? asset('images/employees/' . $employee->photo)
        : null;
@endphp

<div class="employee-page">
    <div class="page-heading">
        <div>
            <h1>الملف الشخصي</h1>
            <p>المعلومات الشخصية وبيانات التوظيف.</p>
        </div>
    </div>

    <div class="profile-grid">
        <aside class="profile-card">
            <div class="profile-avatar">
                @if($photoPath)
                    <img src="{{ $photoPath }}" alt="{{ $employee->nom_complet }}">
                @else
                    <i class="fas fa-user"></i>
                @endif
                <span><i class="fas fa-camera"></i></span>
            </div>
            <h2>{{ $employee->nom_complet }}</h2>
            <p>رقم التأجير: {{ $employee->matricule }}</p>
            <p>CIN: {{ $employee->cin }}</p>
            @if($employee->telephone)
                <p>الهاتف: {{ $employee->telephone }}</p>
            @endif
            <span class="badge-soft success">{{ $employee->statut_administratif }}</span>
        </aside>

        <section class="profile-details">
            <div class="portal-card">
                <div class="portal-card-header">
                    <h2>معلومات شخصية</h2>
                </div>
                <dl class="info-list">
                    <div><dt>الاسم الكامل</dt><dd>{{ $employee->nom_complet }}</dd></div>
                    <div><dt>تاريخ الميلاد</dt><dd>{{ $employee->date_naissance?->format('d/m/Y') }}</dd></div>
                    <div><dt>البريد الإلكتروني</dt><dd>{{ auth()->user()->email }}</dd></div>
                    <div><dt>الهاتف</dt><dd>{{ $employee->telephone ?? 'غير محدد' }}</dd></div>
                </dl>
            </div>

            <div class="portal-card">
                <div class="portal-card-header">
                    <h2>معلومات التوظيف</h2>
                </div>
                <dl class="info-list">
                    <div><dt>تاريخ التوظيف</dt><dd>{{ $employee->date_embauche?->format('d/m/Y') }}</dd></div>
                    <div><dt>سنوات العمل</dt><dd>{{ $yearsOfService }} سنوات</dd></div>
                    <div><dt>المصلحة</dt><dd>{{ $employee->service }}</dd></div>
                    <div><dt>المنصب</dt><dd>{{ $employee->fonction }}</dd></div>
                    <div><dt>السلم</dt><dd>{{ $employee->grade }}</dd></div>
                </dl>
            </div>
        </section>
    </div>
</div>
@endsection
