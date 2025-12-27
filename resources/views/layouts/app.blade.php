<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - نظام إدارة العقارات</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            display: flex;
            flex-direction: column;
        }
        
        .navbar {
            flex-shrink: 0;
        }
        
        .container-fluid {
            flex: 1;
            display: flex;
            padding: 0;
            min-height: 0;
        }
        
        .row {
            flex: 1;
            margin: 0;
            min-height: 0;
        }
        
        .sidebar {
            background: linear-gradient(180deg, #1a2530 0%, #2c3e50 100%);
            padding: 0 !important;
            width: 250px;
            display: flex;
            flex-direction: column;
            height: 100%; 
        }
        
        .navbar-brand {
            font-weight: bold;
        }
        
        .image-hover-effect {
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            cursor: pointer;
        }
        
        .image-hover-effect:hover {
            transform: scale(1.1);
            box-shadow: 0 10px 20px rgba(0,0,0,0.2);
            z-index: 10;
            position: relative;
        }
        

        .sidebar .list-group {
            flex: 1;
            display: flex;
            flex-direction: column;
            padding: 15px;
            margin: 0;
            overflow-y: auto;
            min-height: 0;
        }
        

        .sidebar .main-menu {
            flex: 0 0 auto;
            display: flex;
            flex-direction: column;
        }
        
        .sidebar .list-group-item {
            background-color: rgba(255, 255, 255, 0.08);
            color: #ecf0f1;
            border: none;
            border-radius: 6px;
            margin: 3px 0;
            padding: 8px 12px;
            transition: all 0.2s;
            font-size: 13px;
            min-height: 40px;
            display: flex;
            align-items: center;
        }
        
        .sidebar .list-group-item:hover {
            background-color: rgba(52, 152, 219, 0.3);
        }

        .quick-actions {
            margin: 15px 0;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            flex: 0 0 auto;
        }
        
        .quick-actions .action-btn {
            display: block;
            background: #3498db;
            color: white;
            text-decoration: none;
            padding: 6px 10px;
            border-radius: 5px;
            margin: 5px 0;
            text-align: center;
            font-size: 12px;
            transition: background 0.3s;
        }
        
        .quick-actions .action-btn:hover {
            background: #2980b9;
        }
        

        .notifications {
            margin: 10px 0;
            padding: 10px;
            background: rgba(231, 76, 60, 0.1);
            border-radius: 8px;
            border-right: 3px solid #e74c3c;
            flex: 0 0 auto;
        }
        
        .notifications p {
            margin: 0;
            font-size: 12px;
            color: #e74c3c;
        }

        .social-media {
            margin: 10px 0;
            padding: 10px;
            background: rgba(255, 255, 255, 0.05);
            border-radius: 8px;
            flex: 0 0 auto;
        }
        
        .social-media p {
            margin: 3px 0;
            font-size: 12px;
            color: #bdc3c7;
        }
        

        .user-info {
            margin-top: 15px;
            padding: 10px;
            background: rgba(255, 255, 255, 0.08);
            border-radius: 8px;
            text-align: center;
            flex: 0 0 auto;
        }
        
        .user-info p {
            margin: 3px 0;
            font-size: 12px;
            color: #3498db;
        }
        

        .col-md-9 {
            flex: 1;
            padding: 25px;
            overflow-y: auto;
            height: 100%;
            min-height: 0;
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

                    <a class="nav-link" href="{{ route('contact.index') }}">
                        <i class="fas fa-phone me-1"></i> اتصل بنا
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="btn btn-outline-light btn-sm">تسجيل الخروج</button>
                    </form>
                @else
                    <a class="nav-link" href="{{ route('login') }}">تسجيل الدخول</a>
                    <a class="nav-link" href="{{ route('register') }}">تسجيل جديد</a>
                @endauth
            </div>
        </div>
    </nav>

    <div class="container-fluid">
        <div class="row">
            @auth
            <div class="col-md-3 sidebar">
                <div class="list-group">

                    <div class="main-menu">
                        <a href="{{ route('dashboard') }}" class="list-group-item list-group-item-action">لوحة التحكم</a>
                        <a href="{{ route('properties.index') }}" class="list-group-item list-group-item-action">العقارات</a>
                        <a href="{{ route('contracts.index') }}" class="list-group-item list-group-item-action">العقود</a>
                        <a href="{{ route('maintenance.index') }}" class="list-group-item list-group-item-action">طلبات الصيانة</a>
                        <a href="{{ route('invoices.index') }}" class="list-group-item list-group-item-action">الفواتير</a>
                        <a href="{{ route('payments.index') }}" class="list-group-item list-group-item-action">المدفوعات</a>
                        <a href="{{ route('users.index') }}" class="list-group-item list-group-item-action">المستخدمين</a>
                        <a href="{{ route('profiles.my-profile') }}" class="list-group-item list-group-item-action">الملف الشخصي</a>
                    </div>

                    <div class="quick-actions">
                        <p style="font-size: 12px; color: #3498db; margin-bottom: 8px;">الإجراءات السريعة</p>
                        <a href="{{ route('payments.create') }}" class="action-btn">تسديد دفعة</a>
                        <a href="{{ route('profiles.my-profile') }}" class="action-btn">تعديل الملف الشخصي</a>
                    </div>

                    <div class="notifications">
                        <p style="font-weight: bold; margin-bottom: 5px;">التنبيهات</p>
                        <p>لديك 1 فاتورة غير مدفوعة (غير الطوائب)</p>
                        <p>لديك 1 طلب صيانة معلق (غير الطلبات)</p>
                    </div>
                    
 
                    <div class="social-media">
                        <p style="font-weight: bold; color: #3498db; margin-bottom: 5px;">وسائل التواصل</p>
                        <p>الدعم الفني</p>
                        <p>الطوارئ</p>
                        <p>واتساب</p>
                    </div>

                    <div class="user-info">
                        <p style="font-weight: bold;">مرحباً، {{ auth()->user()->name }}</p>
                        <p>آخر دخول: اليوم</p>
                        <p>2025 الخميس, 25 ديسمبر</p>
                    </div>
                </div>
            </div>
            @endauth

            <div class="@auth col-md-9 @else col-12 @endauth">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif

                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>