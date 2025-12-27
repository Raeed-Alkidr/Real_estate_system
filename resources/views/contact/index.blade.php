<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>اتصل بنا - نظام إدارة العقارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        body {
            background-color: #f8f9fa;
        }
        .contact-card {
            transition: transform 0.3s ease;
            border-radius: 15px;
        }
        .contact-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        }
        .social-icon {
            width: 50px;
            height: 50px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 50%;
            transition: all 0.3s ease;
        }
        .social-icon:hover {
            transform: scale(1.1);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="/">
                <i class="fas fa-building me-2"></i> نظام العقارات
            </a>
            <div class="navbar-nav ms-auto">
                @auth
                    <span class="navbar-text me-3">مرحباً، {{ auth()->user()->name }}</span>
                    
                    <a class="nav-link me-3" href="{{ route('dashboard') }}">
                        <i class="fas fa-home me-1"></i> الرئيسية
                    </a>
                    
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">
                            <i class="fas fa-sign-out-alt me-1"></i> تسجيل الخروج
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>


    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1 class="text-primary">
                        <i class="fas fa-headset me-2"></i> اتصل بنا
                    </h1>
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right me-1"></i> العودة للوحة التحكم
                    </a>
                </div>


                <div class="row g-4">
                    <div class="col-lg-8">
                        <div class="card contact-card border-0 shadow">
                            <div class="card-header bg-primary text-white py-3">
                                <h4 class="mb-0">
                                    <i class="fas fa-user-shield me-2"></i> فريق الإدارة والدعم
                                </h4>
                            </div>
                            <div class="card-body p-4">
                                @if($superAdmin)
                 
                                <div class="card mb-4 border-start border-5 border-warning">
                                    <div class="card-body">
                                        <div class="row align-items-center">
                                            <div class="col-auto">
                                                <div class="bg-warning rounded-circle p-3">
                                                    <i class="fas fa-crown fa-2x text-white"></i>
                                                </div>
                                            </div>
                                            <div class="col">
                                                <h5 class="mb-1">{{ $superAdmin->name }}</h5>
                                                <p class="text-muted mb-2">مدير عام النظام</p>
                                                
                                                <div class="d-flex flex-wrap gap-2 mt-3">
                                                    <a href="tel:0999999999" class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-phone me-1"></i> 0999999999
                                                    </a>
                                                    <a href="mailto:admin@realestate.com" class="btn btn-sm btn-outline-info">
                                                        <i class="fas fa-envelope me-1"></i> admin@realestate.com
                                                    </a>
                                                    <a href="https://wa.me/0999999999" target="_blank" class="btn btn-sm btn-outline-success">
                                                        <i class="fab fa-whatsapp me-1"></i> واتساب
                                                    </a>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                @endif

                                <div class="row">
                                    @forelse($admins as $admin)
                                        @if($admin->id != 1) 
                                        <div class="col-md-6 mb-3">
                                            <div class="card h-100 border">
                                                <div class="card-body">
                                                    <div class="d-flex align-items-start">
                                                        <div class="me-3">
                                                            <i class="fas fa-user-tie fa-2x text-info"></i>
                                                        </div>
                                                        <div>
                                                            <h6 class="mb-1">{{ $admin->name }}</h6>
                                                            <p class="text-muted small mb-2">
                                                                {{ $admin->is_trusted ? 'مدير موثوق' : 'مدير عادي' }}
                                                            </p>
                                                            <p class="mb-1 small">
                                                                <i class="fas fa-envelope text-muted me-1"></i>
                                                                {{ $admin->email }}
                                                            </p>
                                                            <p class="mb-0 small">
                                                                <i class="fas fa-phone text-muted me-1"></i>
                                                                09XXXXXXXX
                                                            </p>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                        @endif
                                    @empty
                                        <div class="col-12">
                                            <div class="alert alert-info text-center">
                                                <i class="fas fa-info-circle me-2"></i>
                                                لا يوجد مدراء متاحين حالياً
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="col-lg-4">

                        <div class="card contact-card border-0 shadow mb-4">
                            <div class="card-header bg-dark text-white py-3">
                                <h4 class="mb-0">
                                    <i class="fas fa-hashtag me-2"></i> وسائل التواصل
                                </h4>
                            </div>
                            <div class="card-body p-4 text-center">
                                <div class="d-flex justify-content-center gap-3 mb-3">
                                    <a href="#" class="social-icon btn btn-outline-primary">
                                        <i class="fab fa-facebook-f fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-icon btn btn-outline-info">
                                        <i class="fab fa-twitter fa-lg"></i>
                                    </a>
                                    <a href="#" class="social-icon btn btn-outline-danger">
                                        <i class="fab fa-instagram fa-lg"></i>
                                    </a>
                                    <a href="https://wa.me/0999999999" target="_blank" class="social-icon btn btn-outline-success">
                                        <i class="fab fa-whatsapp fa-lg"></i>
                                    </a>
                                </div>
                                <p class="text-muted small mb-0">
                                    تابعنا على وسائل التواصل الاجتماعي
                                </p>
                            </div>
                        </div>

                        <div class="card contact-card border-0 shadow mb-4">
                            <div class="card-header bg-info text-white py-3">
                                <h4 class="mb-0">
                                    <i class="fas fa-clock me-2"></i> أوقات العمل
                                </h4>
                            </div>
                            <div class="card-body p-4">
                                <ul class="list-unstyled mb-0">
                                    <li class="mb-3">
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-calendar-alt text-info me-3"></i>
                                            <div>
                                                <strong>من السبت إلى الخميس:</strong>
                                                <p class="mb-0 text-muted">9:00 ص - 5:00 م</p>
                                            </div>
                                        </div>
                                    </li>
                                    <li>
                                        <div class="d-flex align-items-center">
                                            <i class="fas fa-coffee text-info me-3"></i>
                                            <div>
                                                <strong>الجمعة:</strong>
                                                <p class="mb-0 text-muted">إجازة</p>
                                            </div>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>

                        <div class="card contact-card border-0 shadow">
                            <div class="card-header bg-success text-white py-3">
                                <h4 class="mb-0">
                                    <i class="fas fa-map-marker-alt me-2"></i> العنوان
                                </h4>
                            </div>
                            <div class="card-body p-4">
                                <div class="d-flex align-items-start">
                                    <i class="fas fa-building text-success me-3 mt-1"></i>
                                    <div>
                                        <p class="mb-2">
                                            دمشق - المزة<br>
                                            شارع الرئيس
                                        </p>
                                        <p class="mb-0">
                                            <i class="fas fa-phone text-success me-1"></i>
                                            <strong>الاتصال الطارئ:</strong><br>
                                            0999999999
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>