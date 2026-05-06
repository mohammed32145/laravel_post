<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>إضافة بوست جديد - لوحة التحكم</title>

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

        /* Content */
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
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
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
            border-color: #28a745;
            box-shadow: 0 0 0 0.2rem rgba(40, 167, 69, 0.25);
        }

        .btn-save {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 10px 30px;
            font-weight: bold;
            transition: all 0.3s ease;
        }

        .btn-save:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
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

        .user-info-card {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-radius: 12px;
            padding: 15px;
            margin-bottom: 20px;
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
                <a href="{{ route('index') }}" class="sidebar-link">
                    <i class="fas fa-users"></i> المستخدمين
                </a>
                <a href="{{ route('admin.posts_all') }}" class="sidebar-link">
                    <i class="fas fa-newspaper"></i> جميع البوستات
                </a>
                <a href="{{ route('admin.add_post_view') }}" class="sidebar-link active">
                    <i class="fas fa-plus-circle"></i> إضافة بوست
                </a>
            </div>
            <div class="p-3 text-center text-white-50 small border-top">
                <i class="fas fa-user-check me-1"></i>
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
                            <i class="fas fa-plus-circle text-success me-2"></i>
                            إضافة بوست جديد
                        </h2>
                        <p class="text-muted mb-0">
                            أضف بوست جديد لأي مستخدم في النظام
                        </p>
                    </div>
                    <div>
                        <span class="badge bg-success p-2">
                            <i class="fas fa-plus me-1"></i>
                            وضع الإضافة
                        </span>
                    </div>
                </div>
            </div>

            <!-- رسائل النجاح والخطأ -->
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if(session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    {{ session('error') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <!-- عرض أخطاء التحقق -->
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
                    <i class="fas fa-plus-circle me-2"></i>
                    بيانات البوست الجديد
                </div>
                <div class="card-body">

                    <form action="{{ route('admin.add_post') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <!-- اختيار المستخدم -->
                        <div class="mb-4">
                            <label for="user_id" class="form-label">
                                <i class="fas fa-user me-1 text-success"></i>
                                اسم المستخدم <span class="required-star">*</span>
                            </label>
                            <select name="user_id" 
                                    id="user_id" 
                                    class="form-select form-select-lg @error('user_id') is-invalid @enderror" 
                                    required>
                                <option value="">-- اختر المستخدم --</option>
                                @foreach($users as $user)
                                    <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                                        👤 {{ $user->name }} ({{ $user->email }})
                                        @if($user->role == 'admin') 
                                            <span class="badge bg-danger ms-2">أدمن</span>
                                        @else
                                            <span class="badge bg-success ms-2">مستخدم</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>
                            @error('user_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- عنوان البوست -->
                        <div class="mb-4">
                            <label for="title" class="form-label">
                                <i class="fas fa-heading me-1 text-success"></i>
                                عنوان البوست <span class="required-star">*</span>
                            </label>
                            <input type="text" 
                                   name="title" 
                                   id="title" 
                                   class="form-control form-control-lg @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}" 
                                   placeholder="أدخل عنوان البوست"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <!-- محتوى البوست -->
                        <div class="mb-4">
                            <label for="content" class="form-label">
                                <i class="fas fa-paragraph me-1 text-success"></i>
                                محتوى البوست <span class="required-star">*</span>
                            </label>
                            <textarea name="content" 
                                      id="content" 
                                      class="form-control @error('content') is-invalid @enderror" 
                                      rows="10"
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row mb-4">
                            <!-- حالة البوست -->
                            <div class="col-md-6">
                                <label for="status" class="form-label">
                                    <i class="fas fa-info-circle me-1 text-success"></i>
                                    الحالة <span class="required-star">*</span>
                                </label>
                                <select name="status" 
                                        id="status" 
                                        class="form-select form-select-lg @error('status') is-invalid @enderror" 
                                        required>
                                    <option value="published" {{ old('status') == 'published' ? 'selected' : '' }}>
                                        <i class="fas fa-check-circle text-success"></i> منشور
                                    </option>
                                    <option value="draft" {{ old('status') == 'draft' ? 'selected' : '' }}>
                                        <i class="fas fa-pencil-alt text-warning"></i> مسودة
                                    </option>
                                </select>
                                @error('status')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- صورة البوست -->
                            <div class="col-md-6">
                                <label for="image" class="form-label">
                                    <i class="fas fa-image me-1 text-success"></i>
                                    صورة البوست
                                </label>
                                <input type="file" 
                                       name="image" 
                                       id="image" 
                                       class="form-control form-control-lg @error('image') is-invalid @enderror"
                                       accept="image/*">
                                <small class="text-muted">
                                    <i class="fas fa-info-circle me-1"></i>
                                    الصورة غير مطلوبة، يمكنك تركها فارغة
                                </small>
                                @error('image')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>

                        <!-- أزرار الإجراءات -->
                        <div class="mt-4 d-flex gap-3">
                            <button type="submit" class="btn btn-save btn-lg px-5">
                                <i class="fas fa-save me-2"></i>
                                حفظ البوست
                            </button>
                            <a href="{{ route('admin.posts_all') }}" class="btn btn-cancel btn-lg px-4">
                                <i class="fas fa-times me-2"></i>
                                إلغاء
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- معلومات إضافية -->
            <div class="row mt-4">
                <div class="col-md-12">
                    <div class="user-info-card text-white">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-info-circle fa-2x me-3"></i>
                            <div>
                                <h6 class="mb-1">ملاحظات:</h6>
                                <p class="mb-0 small opacity-75">
                                    • يمكنك إضافة بوست لأي مستخدم في النظام<br>
                                    • الصورة غير مطلوبة، يمكنك تركها فارغة<br>
                                    • البوست المنشور يظهر فوراً في الموقع
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

        </main>
        
        <!-- Footer -->
        <footer class="py-3 px-4 bg-white mt-auto">
            <div class="d-flex align-items-center justify-content-between">
                <div class="text-muted small">
                    <i class="fas fa-copyright me-1"></i>
                    {{ date('Y') }} - لوحة التحكم | جميع الحقوق محفوظة
                </div>
                <div>
                    <a href="#" class="text-muted me-3"><i class="fab fa-facebook"></i></a>
                    <a href="#" class="text-muted me-3"><i class="fab fa-twitter"></i></a>
                    <a href="#" class="text-muted"><i class="fab fa-github"></i></a>
                </div>
            </div>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
    // Toggle Sidebar
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.body.classList.toggle('sb-sidenav-toggled');
    });
</script>

</body>
</html>