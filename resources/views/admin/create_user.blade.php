<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>إضافة مستخدم جديد - لوحة التحكم</title>
    <link href="{{ asset('css/styles.css') }}" rel="stylesheet" />
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js" crossorigin="anonymous"></script>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* تخصيص الـ Navbar */
        .sb-topnav {
            background: linear-gradient(135deg, #1e2a3a 0%, #0d1b2a 100%) !important;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.3);
            padding: 0.5rem 1rem;
        }

        .navbar-brand {
            font-size: 1.5rem;
            font-weight: bold;
            background: linear-gradient(45deg, #fff, #00d4ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
            transition: all 0.3s ease;
        }

        .navbar-brand:hover {
            transform: scale(1.05);
            background: linear-gradient(45deg, #fff, #ff6b6b);
            -webkit-background-clip: text;
            background-clip: text;
        }

        #sidebarToggle {
            color: #ffffff;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        #sidebarToggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* تخصيص الـ Dropdown */
        .dropdown-toggle {
            display: flex;
            align-items: center;
            gap: 8px;
            background: rgba(255, 255, 255, 0.1);
            border-radius: 25px;
            padding: 8px 16px !important;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-2px);
        }

        .dropdown-menu {
            border: none;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            margin-top: 10px;
            animation: fadeInDown 0.3s ease;
        }

        @keyframes fadeInDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .dropdown-item {
            padding: 10px 20px;
            transition: all 0.3s ease;
            border-radius: 10px;
            margin: 5px;
        }

        .dropdown-item:hover {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            transform: translateX(5px);
        }

        /* تخصيص الـ Sidebar */
        .sb-sidenav-dark {
            background: linear-gradient(180deg, #1e2a3a 0%, #0f172a 100%) !important;
        }

        .sb-sidenav .sb-sidenav-menu .nav .sb-sidenav-menu-heading {
            color: #00d4ff;
            font-weight: bold;
            letter-spacing: 1px;
        }

        .sb-sidenav .sb-sidenav-menu .nav .nav-link {
            transition: all 0.3s ease;
            border-radius: 10px;
            margin: 5px 10px;
        }

        .sb-sidenav .sb-sidenav-menu .nav .nav-link:hover {
            background: rgba(0, 212, 255, 0.2);
            transform: translateX(-5px);
        }

        .sb-sidenav .sb-sidenav-menu .nav .nav-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white !important;
        }

        .sb-sidenav-footer {
            background: rgba(0, 0, 0, 0.3);
            border-top: 1px solid rgba(255, 255, 255, 0.1);
        }

        /* تخصيص الفورم */
        .form-label {
            font-weight: 600;
            margin-bottom: 8px;
            color: #333;
        }

        .required-star {
            color: #ff4757;
        }

        .form-control, .form-select {
            border-radius: 10px;
            border: 2px solid #e0e0e0;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-save {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
        }

        .btn-secondary {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            border-radius: 10px;
            transition: all 0.3s ease;
        }

        .btn-secondary:hover {
            transform: translateY(-2px);
        }

        .card {
            border-radius: 20px;
            overflow: hidden;
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-weight: bold;
        }

        .breadcrumb {
            background: transparent;
            padding: 0;
        }

        .breadcrumb-item a {
            color: #667eea;
            text-decoration: none;
        }

        .breadcrumb-item.active {
            color: #6c757d;
        }

        .alert {
            border-radius: 15px;
            border: none;
        }

        footer {
            background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%) !important;
        }
    </style>
</head>
<body class="sb-nav-fixed">
    <!-- Top Navigation Bar محسّن -->
    <nav class="sb-topnav navbar navbar-expand navbar-dark bg-dark">
        <a class="navbar-brand ps-3" href="{{ url('/admin') }}">
            <i class="fas fa-crown me-2"></i>لوحة التحكم
        </a>
        <button class="btn btn-link btn-sm order-1 order-lg-0 me-4 me-lg-0" id="sidebarToggle">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        
        <!-- Search Bar -->
        <form class="d-none d-md-inline-block form-inline ms-auto me-0 me-md-3 my-2 my-md-0">
            <div class="input-group">
                <input class="form-control" type="text" placeholder="بحث..." aria-label="Search" style="border-radius: 25px 0 0 25px;">
                <button class="btn btn-primary" type="button" style="border-radius: 0 25px 25px 0;">
                    <i class="fas fa-search"></i>
                </button>
            </div>
        </form>
        
        <!-- User Dropdown -->
        <ul class="navbar-nav ms-auto ms-md-0 me-3 me-lg-4">
            <li class="nav-item dropdown">
                <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown">
                    <i class="fas fa-user-circle fa-lg me-1"></i> 
                    <span>{{ auth()->user()->name ?? 'Admin' }}</span>
                </a>
                <ul class="dropdown-menu dropdown-menu-end">
                    <li>
                        <a class="dropdown-item" href="#!">
                            <i class="fas fa-user me-2"></i>الملف الشخصي
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#!">
                            <i class="fas fa-chart-line me-2"></i>النشاطات
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#!">
                            <i class="fas fa-bell me-2"></i>الإشعارات
                            <span class="badge bg-danger ms-2">3</span>
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item" href="#!">
                            <i class="fas fa-cog me-2"></i>الإعدادات
                        </a>
                    </li>
                    <li><hr class="dropdown-divider" /></li>
                    <li>
                        <a class="dropdown-item text-danger" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                            <i class="fas fa-sign-out-alt me-2"></i>تسجيل خروج
                        </a>
                        <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
                    </li>
                </ul>
            </li>
        </ul>
    </nav>

    <div id="layoutSidenav">
        <!-- Sidebar محسّن -->
      
        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main>
                <div class="container-fluid px-4">
                    <div class="d-flex justify-content-between align-items-center mt-4 mb-3">
                        <h1 class="mt-0">
                            <i class="fas fa-user-plus me-2 text-primary"></i>
                            إضافة مستخدم جديد
                        </h1>
                        <div>
                            <span class="badge bg-primary p-2">
                                <i class="fas fa-calendar-alt me-1"></i>
                                {{ now()->format('Y-m-d') }}
                            </span>
                        </div>
                    </div>
                    
                    <ol class="breadcrumb mb-4">
                        <li class="breadcrumb-item">
                            <a href="{{ url('/admin') }}">
                                <i class="fas fa-home me-1"></i>الرئيسية
                            </a>
                        </li>
                        <li class="breadcrumb-item">
                            <a href="{{ route('index') }}">
                                <i class="fas fa-users me-1"></i>المستخدمين
                            </a>
                        </li>
                        <li class="breadcrumb-item active">
                            <i class="fas fa-user-plus me-1"></i>إضافة مستخدم
                        </li>
                    </ol>

                    <!-- عرض أخطاء التحقق -->
                    @if($errors->any())
                        <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
                            <i class="fas fa-exclamation-triangle me-2 fa-lg"></i>
                            <strong>حدثت بعض الأخطاء:</strong>
                            <ul class="mb-0 mt-2">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    @endif

                    <div class="card shadow-lg border-0 rounded-4">
                        <div class="card-header bg-gradient text-white rounded-top-4">
                            <i class="fas fa-edit me-2 fa-lg"></i>
                            بيانات المستخدم الجديد
                        </div>
                        <div class="card-body p-4">
                            <form action="{{ route('admin.users.store') }}" method="POST">
                                @csrf
                                
                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="name" class="form-label">
                                            <i class="fas fa-user me-1 text-primary"></i>
                                            الاسم الكامل <span class="required-star">*</span>
                                        </label>
                                        <input type="text" 
                                               name="name" 
                                               id="name" 
                                               class="form-control form-control-lg @error('name') is-invalid @enderror" 
                                               value="{{ old('name') }}" 
                                               placeholder="أدخل الاسم الكامل"
                                               required>
                                        @error('name')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="email" class="form-label">
                                            <i class="fas fa-envelope me-1 text-primary"></i>
                                            البريد الإلكتروني <span class="required-star">*</span>
                                        </label>
                                        <input type="email" 
                                               name="email" 
                                               id="email" 
                                               class="form-control form-control-lg @error('email') is-invalid @enderror" 
                                               value="{{ old('email') }}" 
                                               placeholder="example@domain.com"
                                               required>
                                        @error('email')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="password" class="form-label">
                                            <i class="fas fa-lock me-1 text-primary"></i>
                                            كلمة المرور <span class="required-star">*</span>
                                        </label>
                                        <input type="password" 
                                               name="password" 
                                               id="password" 
                                               class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                               placeholder="********"
                                               required>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            يجب أن تكون 8 أحرف على الأقل
                                        </small>
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    
                                    <div class="col-md-6">
                                        <label for="password_confirmation" class="form-label">
                                            <i class="fas fa-check-circle me-1 text-primary"></i>
                                            تأكيد كلمة المرور <span class="required-star">*</span>
                                        </label>
                                        <input type="password" 
                                               name="password_confirmation" 
                                               id="password_confirmation" 
                                               class="form-control form-control-lg" 
                                               placeholder="********"
                                               required>
                                    </div>
                                </div>

                                <div class="row mb-4">
                                    <div class="col-md-6">
                                        <label for="role" class="form-label">
                                            <i class="fas fa-shield-alt me-1 text-primary"></i>
                                            الصلاحية <span class="required-star">*</span>
                                        </label>
                                        <select name="role" 
                                                id="role" 
                                                class="form-select form-select-lg @error('role') is-invalid @enderror" 
                                                required>
                                            <option value="user" {{ old('role') == 'user' ? 'selected' : '' }}>
                                                <i class="fas fa-user"></i> 👤 مستخدم عادي
                                            </option>
                                            <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                                                <i class="fas fa-crown"></i> 👑 أدمن
                                            </option>
                                        </select>
                                        <small class="text-muted">
                                            <i class="fas fa-info-circle me-1"></i>
                                            الأدمن يمكنه إدارة المستخدمين والمقالات
                                        </small>
                                        @error('role')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>

                                <div class="mt-4 d-flex gap-3">
                                    <button type="submit" class="btn btn-save btn-lg px-5">
                                        <i class="fas fa-save me-2"></i>
                                        حفظ المستخدم
                                    </button>
                                    <a href="{{ route('index') }}" class="btn btn-secondary btn-lg px-4">
                                        <i class="fas fa-times me-2"></i>
                                        إلغاء
                                    </a>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>
            </main>
            
            <!-- Footer محسّن -->
            <footer class="py-4 mt-auto">
                <div class="container-fluid px-4">
                    <div class="d-flex align-items-center justify-content-between flex-wrap">
                        <div class="text-muted">
                            <i class="fas fa-copyright me-1"></i>
                            {{ date('Y') }} - لوحة التحكم | جميع الحقوق محفوظة
                        </div>
                        <div>
                            <a href="#" class="text-decoration-none me-3">
                                <i class="fab fa-facebook me-1"></i>
                            </a>
                            <a href="#" class="text-decoration-none me-3">
                                <i class="fab fa-twitter me-1"></i>
                            </a>
                            <a href="#" class="text-decoration-none me-3">
                                <i class="fab fa-linkedin me-1"></i>
                            </a>
                            <a href="#" class="text-decoration-none">
                                <i class="fab fa-github me-1"></i>
                            </a>
                        </div>
                    </div>
                </div>
            </footer>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('js/scripts.js') }}"></script>
</body>
</html>