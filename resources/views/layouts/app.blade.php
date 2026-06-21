<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="{{ app()->getLocale() === 'fr' ? 'ltr' : 'rtl' }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title') - {{ __('messages.system_title') }}</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400;1,700&family=Tajawal:wght@200;300;400;500;700;800;900&display=swap" rel="stylesheet">
    @if(app()->getLocale() === 'fr')
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    @else
        <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.rtl.min.css" rel="stylesheet">
    @endif
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    @yield('styles')
</head>
<body style="font-family: 'Tajawal', sans-serif;">
    <div class="d-flex">
        <!-- Sidebar -->
        @auth
        <nav class="sidebar">
            <div class="sidebar-header">
                <h5 class="mb-0">{{ __('messages.system_title') }}</h5>
                <button type="button" class="btn-close btn-close-white d-lg-none" data-bs-toggle="collapse" data-bs-target="#navbarNav"></button>
            </div>
            <ul class="nav flex-column">
                @if(Auth::user()->isAdmin())
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}">
                        <i class="fas fa-tachometer-alt"></i> {{ __('messages.dashboard.title') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.employees.*') ? 'active' : '' }}" href="{{ route('admin.employees.index') }}">
                        <i class="fas fa-users"></i> {{ __('messages.employees.title') }}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.certificates.*') ? 'active' : '' }}" href="{{ route('admin.certificates.index') }}">
                        <i class="fas fa-certificate"></i> الشواهد
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.requests.*') ? 'active' : '' }}" href="{{ route('admin.requests.index') }}">
                        <i class="fas fa-file-alt"></i> طلبات الموظفين
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('admin.settings.*') ? 'active' : '' }}" href="{{ route('admin.settings.index') }}">
                        <i class="fas fa-cog"></i> {{ __('messages.sidebar.settings') }}
                    </a>
                </li>
                @else
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee.dashboard') ? 'active' : '' }}" href="{{ route('employee.dashboard') }}">
                        <i class="fas fa-home"></i> لوحة التحكم
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee.profile') ? 'active' : '' }}" href="{{ route('employee.profile') }}">
                        <i class="fas fa-user"></i> الملف الشخصي
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee.certificates') ? 'active' : '' }}" href="{{ route('employee.certificates') }}">
                        <i class="fas fa-award"></i> شهاداتي
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee.requests') ? 'active' : '' }}" href="{{ route('employee.requests') }}">
                        <i class="fas fa-file-alt"></i> طلباتي
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link {{ Route::is('employee.notifications') ? 'active' : '' }}" href="{{ route('employee.notifications') }}">
                        <i class="fas fa-bell"></i> الإشعارات
                    </a>
                </li>
                @endif
                <li class="nav-item mt-4">
                    <form action="{{ route('logout') }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-danger w-100">
                            <i class="fas fa-sign-out-alt"></i> {{ __('messages.sidebar.logout') }}
                        </button>
                    </form>
                </li>
            </ul>
        </nav>
        @endauth

        <!-- Main Content -->
        <main class="main-content flex-grow-1">
            <!-- Top Bar -->
            @auth
            <nav class="navbar navbar-expand-lg navbar-light bg-light border-bottom">
                <div class="container-fluid justify-content-between">
                    <div class="d-flex align-items-center gap-2">
                        <span class="navbar-text">
                            <i class="fas fa-user-circle"></i> {{ Auth::user()->name }}
                        </span>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @php
                            $nextLocale = app()->getLocale() === 'fr' ? 'ar' : 'fr';
                        @endphp
                        <a href="{{ route('locale.switch', $nextLocale) }}"
                           class="btn btn-outline-success btn-sm">
                            <i class="fas fa-language"></i>
                            {{ $nextLocale === 'fr' ? __('messages.locale.french') : __('messages.locale.arabic') }}
                        </a>
                    </div>
                </div>
            </nav>
            @endauth

            <!-- Content -->
            <div class="content-wrapper">
                @if ($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <strong>خطأ!</strong>
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if (session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/script.js') }}"></script>
    @yield('scripts')
</body>
</html>
