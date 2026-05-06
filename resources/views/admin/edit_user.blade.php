<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>تعديل مستخدم - لوحة التحكم</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }
        
        body {
            background: #f0f2f5;
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: linear-gradient(135deg, #1e2a3a 0%, #0d1b2a 100%) !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
            padding: 0.8rem 1rem;
        }

        .navbar-brand {
            font-size: 1.4rem;
            font-weight: bold;
            background: linear-gradient(45deg, #fff, #00d4ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
        }

        #sidebarToggle {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 10px;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        #sidebarToggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        /* Sidebar */
        #layoutSidenav {
            display: flex;
            min-height: calc(100vh - 72px);
        }

        #layoutSidenav_nav {
            width: 270px;
            background: linear-gradient(180deg, #1e2a3a 0%, #0f172a 100%);
            transition: all 0.3s ease;
        }

        .sb-sidenav-toggled #layoutSidenav_nav {
            margin-right: -270px;
        }

        #layoutSidenav_content {
            flex-grow: 1;
            background: #f0f2f5;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 12px 1.5rem;
            color: #e0e0e0;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 5px 10px;
            border-radius: 12px;
        }

        .sidebar-link:hover {
            background: rgba(0, 212, 255, 0.15);
            color: white;
            transform: translateX(-5px);
        }

        .sidebar-link.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        /* Form Styling */
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .card {
            border: none;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 1.5rem;
            border: none;
        }

        .card-body {
            padding: 2rem;
        }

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
            padding: 0.6rem 1rem;
            transition: all 0.3s ease;
        }

        .form-control:focus, .form-select:focus {
            border-color: #667eea;
            box-shadow: 0 0 0 0.2rem rgba(102, 126, 234, 0.25);
        }

        .btn-update {
            background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-update:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(255, 193, 7, 0.4);
        }

        .btn-cancel {
            background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-cancel:hover {
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 12px;
            border: none;
        }

        .info-box {
            background: #f8f9fc;
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
            border-right: 4px solid #667eea;
        }

        @media (max-width: 768px) {
            .card-body {
                padding: 1rem;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">

<!-- Navbar -->
<nav class="navbar navbar-dark navbar-expand px-3">
    <div class="d-flex align-items-center">
        <button class="btn text-white" id="sidebarToggle">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        <span class="navbar-brand ms-3">
            <i class="fas fa-crown me-2"></i>
            لوحة التحكم
        </span>
    </div>

    <div class="ms-auto">
        <div class="dropdown">
            <a class="text-white dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown">
                <i class="fas fa-user-circle fa-lg me-2"></i>
                <span>{{ auth()->user()->name ?? 'Admin' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    <a class="dropdown-item py-2" href="#" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>تسجيل خروج
                    </a>
                </li>
            </ul>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </div>
</nav>

<div id="layoutSidenav">

    <!-- Sidebar -->
    <div id="layoutSidenav_nav">
        <div class="d-flex flex-column h-100">
            <div class="flex-grow-1 p-3">
                <h5 class="text-white mb-3">
                    <i class="fas fa-chart-line me-2"></i> القائمة
                </h5>
                <a href="{{ url('/admin') }}" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="{{ route('index') }}" class="sidebar-link active">
                    <i class="fas fa-users"></i> المستخدمين
                </a>
                <a href="{{ route('index') }}" class="sidebar-link">
                    <i class="fas fa-newspaper"></i> المقالات
                </a>
            </div>
            <div class="p-3 text-center text-white-50 small border-top">
                متصل كـ: {{ auth()->user()->name ?? 'Admin' }}
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div id="layoutSidenav_content">
        <main class="p-4">

            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-1">
                            <i class="fas fa-user-edit text-warning me-2"></i>
                            تعديل مستخدم
                        </h2>
                        <p class="text-muted mb-0">
                            تعديل بيانات المستخدم {{ $user->name }}
                        </p>
                    </div>
                    <div>
                        <span class="badge bg-warning p-2">
                            <i class="fas fa-edit me-1"></i>
                            وضع التعديل
                        </span>
                    </div>
                </div>
            </div>

            <!-- عرض رسائل الخطأ -->
            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>حدثت بعض الأخطاء:</strong>
                    <ul class="mb-0 mt-2">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <i class="fas fa-edit me-2"></i>
                    بيانات المستخدم
                </div>
                <div class="card-body">

                    <div class="info-box">
                        <i class="fas fa-info-circle text-primary me-2"></i>
                        <strong>ملاحظة:</strong> اترك كلمة المرور فارغة إذا كنت لا تريد تغييرها
                    </div>

                    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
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
                                       value="{{ old('name', $user->name) }}" 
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
                                       value="{{ old('email', $user->email) }}" 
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
                                    كلمة المرور الجديدة
                                </label>
                                <input type="password" 
                                       name="password" 
                                       id="password" 
                                       class="form-control form-control-lg @error('password') is-invalid @enderror" 
                                       placeholder="اتركه فارغاً إذا لا تريد التغيير">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    اتركه فارغاً إذا كنت لا تريد تغيير كلمة المرور
                                </small>
                                @error('password')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                            
                            <div class="col-md-6">
                                <label for="password_confirmation" class="form-label">
                                    <i class="fas fa-check-circle me-1 text-primary"></i>
                                    تأكيد كلمة المرور
                                </label>
                                <input type="password" 
                                       name="password_confirmation" 
                                       id="password_confirmation" 
                                       class="form-control form-control-lg" 
                                       placeholder="تأكيد كلمة المرور">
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
                                    <option value="user" {{ old('role', $user->role) == 'user' ? 'selected' : '' }}>
                                        <i class="fas fa-user"></i> 👤 مستخدم عادي
                                    </option>
                                    <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>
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

                            <div class="col-md-6">
                                <label class="form-label">
                                    <i class="fas fa-calendar-alt me-1 text-primary"></i>
                                    تاريخ التسجيل
                                </label>
                                <input type="text" 
                                       class="form-control" 
                                       value="{{ $user->created_at->format('Y-m-d H:i:s') }}" 
                                       disabled>
                            </div>
                        </div>

                        <div class="mt-4 d-flex gap-3">
                            <button type="submit" class="btn btn-update btn-lg px-5">
                                <i class="fas fa-save me-2"></i>
                                تحديث البيانات
                            </button>
                            <a href="{{ route('index') }}" class="btn btn-cancel btn-lg px-4">
                                <i class="fas fa-times me-2"></i>
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>
        </main>
        
        <!-- Footer -->
        <footer class="py-3 px-4 bg-white mt-auto">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-muted small">
                    <i class="fas fa-copyright me-1"></i>
                    {{ date('Y') }} - لوحة التحكم
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.body.classList.toggle('sb-sidenav-toggled');
    });
</script>

</body>
</html>