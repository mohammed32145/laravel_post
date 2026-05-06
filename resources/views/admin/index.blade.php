<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>إدارة المستخدمين - لوحة التحكم</title>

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

        /* Navbar Styling */
        .navbar {
            background: linear-gradient(135deg, #1e2a3a 0%, #0d1b2a 100%) !important;
            box-shadow: 0 2px 15px rgba(0, 0, 0, 0.2);
            padding: 0.8rem 1rem;
        }

        .navbar-brand {
            font-size: 1.3rem;
            font-weight: bold;
            background: linear-gradient(45deg, #fff, #00d4ff);
            -webkit-background-clip: text;
            background-clip: text;
            color: transparent !important;
        }

        #sidebarToggle {
            background: rgba(255, 255, 255, 0.1);
            border: none;
            border-radius: 8px;
            padding: 8px 12px;
            transition: all 0.3s ease;
        }

        #sidebarToggle:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: scale(1.05);
        }

        .dropdown-toggle {
            background: rgba(255, 255, 255, 0.1);
            border-radius: 20px;
            padding: 8px 16px !important;
            text-decoration: none;
            transition: all 0.3s ease;
        }

        .dropdown-toggle:hover {
            background: rgba(255, 255, 255, 0.2);
        }

        /* Sidebar Styling */
        #layoutSidenav {
            display: flex;
            min-height: calc(100vh - 72px);
        }

        #layoutSidenav_nav {
            width: 260px;
            background: linear-gradient(180deg, #1e2a3a 0%, #0f172a 100%);
            transition: all 0.3s ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
        }

        .sb-sidenav-toggled #layoutSidenav_nav {
            margin-right: -260px;
        }

        #layoutSidenav_content {
            flex-grow: 1;
            background: #f0f2f5;
        }

        .sidebar-menu {
            padding: 1rem 0;
        }

        .sidebar-header {
            color: #00d4ff;
            font-size: 0.75rem;
            text-transform: uppercase;
            letter-spacing: 1px;
            margin: 1rem 1.2rem 0.5rem;
        }

        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 1.2rem;
            color: #e0e0e0;
            text-decoration: none;
            transition: all 0.3s ease;
            margin: 4px 10px;
            border-radius: 10px;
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

        .sidebar-link i {
            width: 24px;
            text-align: center;
        }

        .sidebar-footer {
            background: rgba(0, 0, 0, 0.3);
            padding: 1rem;
            margin-top: auto;
            text-align: center;
            font-size: 0.85rem;
        }

        /* Card Styling */
        .page-header {
            background: white;
            border-radius: 15px;
            padding: 1.2rem 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
        }

        .page-header h2 {
            margin: 0;
            font-size: 1.5rem;
            font-weight: 600;
        }

        .card {
            border: none;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.08);
        }

        .card-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 1.5rem;
            border: none;
        }

        .card-header .btn {
            background: rgba(255, 255, 255, 0.2);
            border: none;
            transition: all 0.3s ease;
        }

        .card-header .btn:hover {
            background: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
        }

        .card-body {
            padding: 1.5rem;
        }

        /* Table Styling */
        .table {
            margin-bottom: 0;
        }

        .table thead th {
            background: #f8f9fc;
            color: #4e73df;
            font-weight: 600;
            border-bottom: 2px solid #e3e6f0;
            padding: 12px;
            text-align: center;
        }

        .table tbody td {
            padding: 12px;
            vertical-align: middle;
            text-align: center;
        }

        .table-hover tbody tr:hover {
            background: #f8f9fc;
            transition: all 0.3s ease;
        }

        .badge {
            padding: 6px 12px;
            border-radius: 20px;
            font-weight: 500;
        }

        .btn-sm {
            margin: 0 3px;
            border-radius: 8px;
            transition: all 0.3s ease;
        }

        .btn-sm:hover {
            transform: translateY(-2px);
        }

        .alert {
            border-radius: 12px;
            border: none;
        }

        /* Pagination */
        .pagination {
            justify-content: center;
            margin-top: 1rem;
        }

        .pagination .page-item .page-link {
            border-radius: 8px;
            margin: 0 3px;
            color: #667eea;
        }

        .pagination .page-item.active .page-link {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border-color: #667eea;
            color: white;
        }

        /* RTL Table */
        .rtl-table th, .rtl-table td {
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .sb-sidenav-toggled #layoutSidenav_nav {
                margin-right: -260px;
            }
            
            .table-responsive {
                overflow-x: auto;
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
                    <a class="dropdown-item py-2" href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>تسجيل خروج
                    </a>
                </li>
            </ul>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                @csrf
            </form>
        </div>
    </div>
</nav>

<div id="layoutSidenav">

    <!-- Sidebar -->
    <div id="layoutSidenav_nav">
        <div class="d-flex flex-column h-100">
            <div class="sidebar-menu flex-grow-1">
                <div class="sidebar-header">
                    <i class="fas fa-home me-1"></i> الرئيسية
                </div>
                <a href="{{ route('index') }}" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i>
                    <span>Dashboard</span>
                </a>

                <div class="sidebar-header mt-3">
                    <i class="fas fa-tools me-1"></i> الإدارة
                </div>
                <a href="{{ route('index') }}" class="sidebar-link active">
                    <i class="fas fa-users"></i>
                    <span>المستخدمين</span>
                </a>
                <a href="{{ route('admin.posts_all') }}" class="sidebar-link">
                    <i class="fas fa-newspaper"></i>
                    <span>البوستات</span>
                </a>
            </div>

            <div class="sidebar-footer">
                <i class="fas fa-user-check me-1"></i>
                متصل كـ: <strong>{{ auth()->user()->name ?? 'Admin' }}</strong>
            </div>
        </div>
    </div>

    <!-- Content -->
    <div id="layoutSidenav_content">
        <main class="p-4">

            <div class="page-header">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2>
                            <i class="fas fa-users text-primary me-2"></i>
                            إدارة المستخدمين
                        </h2>
                        <p class="text-muted mb-0 mt-1">
                            عرض وإدارة جميع المستخدمين المسجلين في النظام
                        </p>
                    </div>
                    <div>
                        <span class="badge bg-primary p-2">
                            <i class="fas fa-calendar-alt me-1"></i>
                            {{ now()->format('Y-m-d') }}
                        </span>
                    </div>
                </div>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>
                    {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-table me-2"></i>
                            قائمة المستخدمين
                        </div>
                        <a href="{{ route('admin.create_user') }}" class="btn btn-primary btn-sm">
                            <i class="fas fa-plus me-1"></i>
                            مستخدم جديد
                        </a>
                    </div>
                </div>

                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover rtl-table">
                            <thead>
                                <tr>
                                    <th width="5%">#ID</th>
                                    <th width="25%">الاسم</th>
                                    <th width="30%">الإيميل</th>
                                    <th width="15%">الدور</th>
                                    <th width="25%">إجراءات</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($users as $user)
                                    <tr>
                                        <td><span class="fw-bold">{{ $user->id }}</span></td>
                                        <td>
                                            <i class="fas fa-user-circle text-primary me-1"></i>
                                            {{ $user->name }}
                                        </td>
                                        <td>
                                            <i class="fas fa-envelope me-1"></i>
                                            {{ $user->email }}
                                        </td>

                                        <td>
                                            @if($user->role === 'admin')
                                                <span class="badge bg-danger">
                                                    <i class="fas fa-crown me-1"></i> أدمن
                                                </span>
                                            @else
                                                <span class="badge bg-success">
                                                    <i class="fas fa-user me-1"></i> مستخدم
                                                </span>
                                            @endif
                                        </td>

                                        <td>
                                            <a href="{{ route('admin.users.edit', $user->id) }}"
                                               class="btn btn-warning btn-sm">
                                                <i class="fas fa-edit me-1"></i> تعديل
                                            </a>

                                            <form action="{{ route('admin.users.destroy', $user->id) }}"
                                                  method="POST"
                                                  style="display:inline-block;">
                                                @csrf
                                                @method('DELETE')
                                                <button class="btn btn-danger btn-sm"
                                                        onclick="return confirm('هل أنت متأكد من حذف هذا المستخدم؟')">
                                                    <i class="fas fa-trash me-1"></i> حذف
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5">
                                            <i class="fas fa-users fa-3x text-muted mb-3 d-block"></i>
                                            <p class="text-muted mb-0">لا يوجد مستخدمين</p>
                                            <a href="{{ route('admin.create_user') }}" class="btn btn-primary btn-sm mt-3">
                                                <i class="fas fa-plus me-1"></i> أضف أول مستخدم
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if($users->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $users->links() }}
                        </div>
                    @endif

                    <div class="mt-3 text-muted text-center">
                        <small>
                            <i class="fas fa-info-circle me-1"></i>
                            إجمالي المستخدمين: {{ $users->total() }}
                        </small>
                    </div>
                </div>
            </div>

        </main>
    </div>
</div>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>

<script>
    document.getElementById('sidebarToggle').addEventListener('click', function () {
        document.body.classList.toggle('sb-sidenav-toggled');
    });
</script>

</body>
</html>