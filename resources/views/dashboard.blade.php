@extends('layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
    <div class="container">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <div>
                        <h1 class="mb-1">لوحة التحكم</h1>
                        <p class="text-muted mb-0">
                            {{ now()->format('H:i') }} | 
                            {{ now()->translatedFormat('Y-m-d') }}
                        </p>
                    </div>
                    <div class="text-end">
                        <span class="badge 
                            @if(auth()->user()->isSuperAdmin()) 
                                bg-danger
                            @elseif(auth()->user()->role === 'admin') 
                                {{ auth()->user()->is_trusted ? 'bg-warning' : 'bg-info' }}
                            @elseif(auth()->user()->role === 'owner') bg-primary
                            @else bg-success @endif fs-6">

                            @if(auth()->user()->isSuperAdmin())
                                مدير عام
                            @elseif(auth()->user()->role === 'admin')
                                {{ auth()->user()->is_trusted ? 'مدير موثوق' : 'مدير عادي' }}
                            @elseif(auth()->user()->role === 'owner')
                                مالك
                            @else
                                مستأجر
                            @endif
                        </span>
                        <p class="small text-muted mt-1 mb-0">
                            آخر دخول: {{ auth()->user()->updated_at->format('Y-m-d H:i') }}
                        </p>
                    </div>
                </div>

                <div class="alert alert-light border mb-4">
                    <div class="d-flex align-items-center">
                        <div class="flex-shrink-0">
                            <i class="fas fa-user-circle fa-2x text-primary"></i>
                        </div>
                        <div class="flex-grow-1 ms-3">
                            <h5 class="mb-1">مرحباً {{ auth()->user()->name }}! </h5>
                            <p class="mb-0">نتمنى لك يوماً مميزاً في إدارة عقاراتك</p>
                        </div>
                    </div>
                </div>

                <div class="row g-3 mb-4">
                    <div class="col-lg-3 col-md-6">
                        <div class="card text-white bg-warning border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-tools me-2"></i> طلبات الصيانة
                                    </h5>
                                    <span class="badge bg-light text-warning">
                                        {{ auth()->user()->maintenanceRequests()->count() }}
                                    </span>
                                </div>
                                <p class="display-4 fw-bold mb-2">
                                    {{ auth()->user()->maintenanceRequests()->count() }}
                                </p>
                                <a href="{{ route('maintenance.index') }}" class="text-white text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>

                    @if(auth()->user()->role === 'tenant' || auth()->user()->role === 'admin')
                    <div class="col-lg-3 col-md-6">
                        <div class="card text-white bg-success border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-file-contract me-2"></i> عقودي
                                    </h5>
                                    <span class="badge bg-light text-success">
                                        {{ auth()->user()->contracts()->count() }}
                                    </span>
                                </div>
                                <p class="display-4 fw-bold mb-2">
                                    {{ auth()->user()->contracts()->count() }}
                                </p>
                                <a href="{{ route('contracts.index') }}" class="text-white text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    @if(auth()->user()->role === 'owner' || auth()->user()->role === 'admin')
                    <div class="col-lg-3 col-md-6">
                        <div class="card text-white bg-primary border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-home me-2"></i> عقاراتي
                                    </h5>
                                    <span class="badge bg-light text-primary">
                                        {{ auth()->user()->properties()->count() }}
                                    </span>
                                </div>
                                <p class="display-4 fw-bold mb-2">
                                    {{ auth()->user()->properties()->count() }}
                                </p>
                                <a href="{{ route('properties.index') }}" class="text-white text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif

                    <div class="col-lg-3 col-md-6">
                        <div class="card text-white bg-info border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-receipt me-2"></i> الفواتير
                                    </h5>
                                    <span class="badge bg-light text-info">
                                        {{ auth()->user()->invoices()->count() }}
                                    </span>
                                </div>
                                <p class="display-4 fw-bold mb-2">
                                    {{ auth()->user()->invoices()->count() }}
                                </p>
                                <a href="{{ route('invoices.index') }}" class="text-white text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-3 col-md-6">
                        <div class="card text-white bg-dark border-0 shadow-sm h-100">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-credit-card me-2"></i> المدفوعات
                                    </h5>
                                    <span class="badge bg-light text-dark">
                                        {{ auth()->user()->payments()->count() }}
                                    </span>
                                </div>
                                <p class="display-4 fw-bold mb-2">
                                    {{ auth()->user()->payments()->count() }}
                                </p>
                                <div class="d-flex flex-column">
                                    <a href="{{ route('payments.index') }}" class="text-white text-decoration-none mb-2">
                                        <i class="fas fa-arrow-left me-1"></i> عرض التفاصيل
                                    </a>
                                    @if(auth()->user()->role === 'tenant')
                                        <a href="{{ route('payments.create') }}" class="text-white text-decoration-none">
                                            <i class="fas fa-plus me-1"></i> إضافة دفعة
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>

                    @if(in_array(auth()->user()->role, ['admin']))
                    <div class="col-lg-3 col-md-6">
                        <div class="card text-white border-0 shadow-sm h-100" style="background: linear-gradient(135deg, #6f42c1 0%, #6610f2 100%) !important;">
                            <div class="card-body">
                                <div class="d-flex justify-content-between align-items-center mb-3">
                                    <h5 class="card-title mb-0">
                                        <i class="fas fa-handshake me-2"></i> طلبات التأجير
                                    </h5>
                                    <span class="badge bg-light" style="color: #6f42c1 !important;">
                                        @php
                                            $pendingRequests = \App\Models\RentalRequest::where('status', 'معلق')->count();
                                        @endphp
                                        {{ $pendingRequests }}
                                    </span>
                                </div>
                                <p class="display-4 fw-bold mb-2">
                                    {{ $pendingRequests }}
                                </p>
                                <a href="{{ route('rental-requests.index') }}" class="text-white text-decoration-none">
                                    <i class="fas fa-arrow-left me-1"></i> عرض الطلبات
                                </a>
                            </div>
                        </div>
                    </div>
                    @endif
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h5 class="card-title mb-4">
                                    <i class="fas fa-bolt text-warning me-2"></i> الإجراءات السريعة
                                </h5>
                                <div class="row g-2">
                                    @if(auth()->user()->role === 'owner' || auth()->user()->role === 'admin')
                                    <div class="col-auto">
                                        <a href="{{ route('properties.create') }}" class="btn btn-primary">
                                            <i class="fas fa-plus me-2"></i> إضافة عقار جديد
                                        </a>
                                    </div>
                                    @endif

                                    @if(auth()->user()->role === 'admin')
                                    <div class="col-auto">
                                        <a href="{{ route('users.create') }}" class="btn btn-success">
                                            <i class="fas fa-user-plus me-2"></i> إضافة مستخدم جديد
                                        </a>
                                    </div>
                                    @endif

                                    @if(auth()->user()->role === 'tenant')
                                    <div class="col-auto">
                                        <a href="{{ route('payments.create') }}" class="btn btn-info">
                                            <i class="fas fa-money-bill-wave me-2"></i> تسديد دفعة
                                        </a>
                                    </div>
                                    @endif

                                    <div class="col-auto">
                                        <a href="{{ route('profiles.my-profile') }}" class="btn btn-outline-secondary">
                                            <i class="fas fa-user-edit me-2"></i> تعديل الملف الشخصي
                                        </a>
                                    </div>

                                    @if(auth()->user()->role === 'admin')
                                    <div class="col-auto">
                                        <a href="{{ route('users.index') }}" class="btn btn-outline-info">
                                            <i class="fas fa-users me-2"></i> إدارة المستخدمين
                                        </a>
                                    </div>
                                    @endif

                                    @if(auth()->user()->role === 'admin')
                                    <div class="col-auto">
                                        <a href="{{ route('rental-requests.index') }}" class="btn btn-outline-primary">
                                            <i class="fas fa-handshake me-2"></i> إدارة طلبات التأجير
                                        </a>
                                    </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-phone text-success me-2"></i> وسائل التواصل
                                </h6>
                                <div class="d-flex flex-wrap gap-2">
                                    <a href="{{ route('contact.index') }}" class="btn btn-outline-primary btn-sm">
                                        <i class="fas fa-headset me-1"></i> الدعم الفني
                                    </a>
                                    <a href="tel:0999999999" class="btn btn-outline-success btn-sm">
                                        <i class="fas fa-phone me-1"></i> الطوارئ
                                    </a>
                                    <a href="https://wa.me/0999999999" target="_blank" class="btn btn-outline-success btn-sm">
                                        <i class="fab fa-whatsapp me-1"></i> واتساب
                                    </a>
                                </div>

                                @if(auth()->user()->role === 'owner')
                                <div class="mt-3 pt-3 border-top">
                                    <h6 class="text-muted small mb-2">المدير المسؤول عن عقاراته:</h6>
                                    @php
                                        $responsibleAdmin = auth()->user()->creator;
                                    @endphp
                                    @if($responsibleAdmin)
                                    <div class="d-flex align-items-center">
                                        <i class="fas fa-user-shield text-warning me-2"></i>
                                        <div>
                                            <p class="mb-0 small">{{ $responsibleAdmin->name }}</p>
                                            <p class="text-muted mb-0 small">
                                                <i class="fas fa-phone me-1"></i>
                                                {{ $responsibleAdmin->contact->phone ?? 'لا يوجد رقم' }}
                                            </p>
                                        </div>
                                    </div>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                    </div>

                    <div class="col-md-6">
                        <div class="card border-0 shadow-sm h-100">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-bell text-primary me-2"></i> التنبيهات
                                </h6>
                               @php
                                   $unpaidInvoices = auth()->user()->invoices()->where('status', 'غير_مدفوعة')->count();
                                   $pendingMaintenance = auth()->user()->maintenanceRequests()->where('status', 'معلق')->count();
                               @endphp

                               @if($unpaidInvoices > 0)
                                   <div class="alert alert-warning alert-dismissible fade show mb-2" role="alert">
                                       <i class="fas fa-exclamation-circle me-2"></i>
                                       لديك {{ $unpaidInvoices }} فاتورة غير مدفوعة
                                       <a href="{{ route('invoices.index') }}?status=غير_مدفوعة" class="alert-link">
                                           (عرض الفواتير)
                                       </a>
                                       <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                   </div>
                               @endif

                               @if($pendingMaintenance > 0)
                                   <div class="alert alert-info alert-dismissible fade show mb-2" role="alert">
                                       <i class="fas fa-tools me-2"></i>
                                       لديك {{ $pendingMaintenance }} طلب صيانة معلق
                                       <a href="{{ route('maintenance.index') }}?status=معلق" class="alert-link">
                                           (عرض الطلبات)
                                       </a>
                                       <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                   </div>
                               @endif

                               @if(auth()->user()->role === 'admin')
                                   @php
                                       $pendingRentalRequests = \App\Models\RentalRequest::where('status', 'معلق')->count();
                                   @endphp
                                   @if($pendingRentalRequests > 0)
                                       <div class="alert alert-primary alert-dismissible fade show mb-2" role="alert">
                                           <i class="fas fa-handshake me-2"></i>
                                           لديك {{ $pendingRentalRequests }} طلب تأجير معلق
                                           <a href="{{ route('rental-requests.index') }}?status=معلق" class="alert-link">
                                               (عرض الطلبات)
                                           </a>
                                           <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                                       </div>
                                   @endif
                               @endif

                               @if($unpaidInvoices === 0 && $pendingMaintenance === 0 && (!isset($pendingRentalRequests) || $pendingRentalRequests === 0))
                                   <p class="text-muted mb-0 text-center py-3">
                                       <i class="fas fa-check-circle text-success me-2"></i>
                                       لا توجد تنبيهات حالياً
                                   </p>
                               @endif
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row mt-4">
                    <div class="col-12">
                        <div class="card border-0 shadow-sm">
                            <div class="card-body">
                                <h6 class="card-title mb-3">
                                    <i class="fas fa-history text-secondary me-2"></i> آخر النشاطات
                                </h6>
                                <div class="row">
                                    <div class="col-md-6">
                                        <div class="list-group list-group-flush">
                                            <div class="list-group-item border-0 px-0 py-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-sign-in-alt me-2"></i>
                                                    آخر دخول: {{ auth()->user()->updated_at->diffForHumans() }}
                                                </small>
                                            </div>
                                            <div class="list-group-item border-0 px-0 py-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-calendar-alt me-2"></i>
                                                    اليوم: {{ now()->translatedFormat('l، d F Y') }}
                                                </small>
                                            </div>
                                            <div class="list-group-item border-0 px-0 py-2">
                                                <small class="text-muted">
                                                    <i class="fas fa-user me-2"></i>
                                                    نوع حسابك: 
                                                    @if(auth()->user()->isSuperAdmin())
                                                        <span class="badge bg-danger">مدير عام</span>
                                                    @elseif(auth()->user()->role === 'admin')
                                                        @if(auth()->user()->is_trusted)
                                                            <span class="badge bg-warning">مدير موثوق</span>
                                                        @else
                                                            <span class="badge bg-info">مدير عادي</span>
                                                        @endif
                                                    @elseif(auth()->user()->role === 'owner')
                                                        <span class="badge bg-primary">مالك</span>
                                                    @else
                                                        <span class="badge bg-success">مستأجر</span>
                                                    @endif
                                                </small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-md-6">
                                        <div class="text-center mt-3">
                                            <p class="text-muted small mb-2">رابط سريع للتواصل:</p>
                                            <div class="d-flex justify-content-center gap-2">
                                                <a href="{{ route('contact.index') }}" class="btn btn-sm btn-outline-dark">
                                                    <i class="fas fa-envelope me-1"></i> اتصل بنا
                                                </a>
                                                <a href="https://wa.me/0999999999" target="_blank" class="btn btn-sm btn-outline-success">
                                                    <i class="fab fa-whatsapp me-1"></i> واتساب
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!request()->has('fa-added'))
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    @endif

    <style>
        .card {
            transition: transform 0.2s ease-in-out;
            border-radius: 10px;
        }
        .card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1) !important;
        }
        .display-4 {
            font-size: 3rem;
            font-weight: 700;
        }
        .badge {
            padding: 0.5em 0.8em;
            font-size: 0.85em;
        }
        .bg-warning {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%) !important;
        }
        .bg-success {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%) !important;
        }
        .bg-primary {
            background: linear-gradient(135deg, #007bff 0%, #0056b3 100%) !important;
        }
        .bg-info {
            background: linear-gradient(135deg, #17a2b8 0%, #138496 100%) !important;
        }
        .bg-dark {
            background: linear-gradient(135deg, #343a40 0%, #23272b 100%) !important;
        }
    </style>
@endsection