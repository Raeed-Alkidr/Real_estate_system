<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>نظام إدارة العقارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .hero-section {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 100px 0;
        }
        .feature-card {
            transition: transform 0.3s;
            border: none;
            box-shadow: 0 4px 6px rgba(0,0,0,0.1);
        }
        .feature-card:hover {
            transform: translateY(-5px);
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand fw-bold" href="/">🏠 نظام العقارات</a>
            <div class="navbar-nav ms-auto">
                <a class="nav-link" href="/login">تسجيل الدخول</a>
                <a class="nav-link" href="/register">تسجيل جديد</a>
            </div>
        </div>
    </nav>

    <section class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">نظام إدارة العقارات</h1>
            <p class="lead mb-5">نظام متكامل لإدارة وتأجير العقارات بشكل إلكتروني</p>
            <a href="/register" class="btn btn-light btn-lg px-4 me-2">ابدأ الآن</a>
            <a href="/login" class="btn btn-outline-light btn-lg px-4">تسجيل الدخول</a>
        </div>
    </section>

    <section class="py-5">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center">
                        <div class="card-body p-4">
                            <div class="text-primary mb-3" style="font-size: 3rem;">🏠</div>
                            <h4 class="card-title">إدارة العقارات</h4>
                            <p class="card-text text-muted">عرض، إضافة، وتعديل العقارات بسهولة</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center">
                        <div class="card-body p-4">
                            <div class="text-success mb-3" style="font-size: 3rem;">📄</div>
                            <h4 class="card-title">العقود الإلكترونية</h4>
                            <p class="card-text text-muted">إنشاء وإدارة عقود الإيجار بشكل آمن</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-4 mb-4">
                    <div class="card feature-card h-100 text-center">
                        <div class="card-body p-4">
                            <div class="text-warning mb-3" style="font-size: 3rem;">🔧</div>
                            <h4 class="card-title">طلبات الصيانة</h4>
                            <p class="card-text text-muted">إدارة طلبات الصيانة والمشاكل بفعالية</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0">© 2025 نظام إدارة العقارات. جميع الحقوق محفوظة.</p>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>