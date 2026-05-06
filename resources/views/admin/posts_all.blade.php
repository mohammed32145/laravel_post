<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>جميع البوستات - لوحة التحكم</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- DataTables -->
    <link href="https://cdn.jsdelivr.net/npm/simple-datatables@7.1.2/dist/style.min.css" rel="stylesheet">
    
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            padding: 1rem 1.5rem;
            border: none;
        }

        .card-body {
            padding: 1.5rem;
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
        }

        .btn-add {
            background: linear-gradient(135deg, #28a745 0%, #20c997 100%);
            border: none;
            border-radius: 10px;
            padding: 8px 20px;
            transition: all 0.3s ease;
        }

        .btn-add:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(40, 167, 69, 0.4);
        }

        .content-preview {
            max-width: 250px;
            overflow: hidden;
            text-overflow: ellipsis;
            white-space: nowrap;
        }

        .user-cell {
            font-weight: 600;
            color: #4e73df;
        }

        .user-avatar {
            width: 35px;
            height: 35px;
            border-radius: 50%;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            display: inline-flex;
            align-items: center;
            justify-content: center;
            color: white;
            margin-left: 8px;
        }

        @media (max-width: 768px) {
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
               <a href="{{ route('index') }}" class="sidebar-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
                <a href="{{ route('index') }}" class="sidebar-link">
                    <i class="fas fa-users"></i> المستخدمين
                </a>
                <a href="{{ route('admin.posts_all') }}" class="sidebar-link active">
                    <i class="fas fa-newspaper"></i> جميع البوستات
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
                            <i class="fas fa-newspaper text-primary me-2"></i>
                            جميع البوستات
                        </h2>
                        <p class="text-muted mb-0">
                            عرض وإدارة جميع بوستات المستخدمين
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

            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <i class="fas fa-table me-2"></i>
                            قائمة البوستات
                        </div>
                        <div class="d-flex gap-2">
                            <a href="{{ route('admin.add_post_view') }}" class="btn btn-add btn-sm">
                                <i class="fas fa-plus me-1"></i>
                                بوست جديد
                            </a>
                            <span class="badge bg-light text-dark">
                                <i class="fas fa-chart-line me-1"></i>
                                إجمالي البوستات: {{ $posts->total() }}
                            </span>
                        </div>
                    </div>
                </div>
                <div class="card-body">

                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead>
                                <tr>
                                    <th width="5%">#ID</th>
                                    <th width="15%">المستخدم</th>
                                    <th width="20%">عنوان البوست</th>
                                    <th width="30%">المحتوى</th>
                                    <th width="10%">الحالة</th>
                                    <th width="10%">تاريخ النشر</th>
                                    <th width="10%">الإجراءات</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($posts as $post)
                                    <tr>
                                        <td><span class="fw-bold">{{ $post->id }}</span></td>
                                        <td>
                                            <div class="d-flex align-items-center justify-content-center">
                                                <div class="user-avatar">
                                                    {{ substr($post->user->name, 0, 1) }}
                                                </div>
                                                <span class="user-cell">{{ $post->user->name }}</span>
                                            </div>
                                            <small class="text-muted d-block">{{ $post->user->email }}</small>
                                        </td>
                                        <td>
                                            <strong>{{ $post->title }}</strong>
                                        </td>
                                        <td>
                                           <div class="content-preview">
    {{ Str::limit(strip_tags($post->content), 80) }}
</div>
                                        </td>
                                        <td>
                                            @if($post->status == 'published')
                                                <span class="badge bg-success">
                                                    <i class="fas fa-check-circle me-1"></i> منشور
                                                </span>
                                            @else
                                                <span class="badge bg-secondary">
                                                    <i class="fas fa-pencil-alt me-1"></i> مسودة
                                                </span>
                                            @endif
                                        </td>
                                        <td>
                                            <small>{{ $post->created_at->format('Y-m-d') }}</small>
                                            <br>
                                            <small class="text-muted">{{ $post->created_at->diffForHumans() }}</small>
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                <a href="{{ route('admin.post_edit', $post->id) }}" 
                                                   class="btn btn-warning btn-sm"
                                                   title="تعديل">
                                                    <i class="fas fa-edit"></i>
                                                </a>
                                                
                                                <button type="button" 
                                                        class="btn btn-danger btn-sm" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#deleteModal{{ $post->id }}"
                                                        title="حذف">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </div>

                                            <!-- Modal حذف -->
                                            <div class="modal fade" id="deleteModal{{ $post->id }}" tabindex="-1">
                                                <div class="modal-dialog modal-dialog-centered">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h5 class="modal-title">
                                                                <i class="fas fa-exclamation-triangle text-danger me-2"></i>
                                                                تأكيد الحذف
                                                            </h5>
                                                            <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                        </div>
                                                        <div class="modal-body text-center">
                                                            <i class="fas fa-trash-alt fa-3x text-danger mb-3 d-block"></i>
                                                            <p>هل أنت متأكد من حذف البوست <strong>"{{ $post->title }}"</strong>؟</p>
                                                            <p class="text-muted small">هذا الإجراء لا يمكن التراجع عنه</p>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">
                                                                <i class="fas fa-times me-1"></i> إلغاء
                                                            </button>
                                                            <form action="{{ route('posts.destroy', $post->id) }}" method="POST" style="display:inline;">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-danger">
                                                                    <i class="fas fa-trash me-1"></i> حذف
                                                                </button>
                                                            </form>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="7" class="text-center py-5">
                                            <i class="fas fa-newspaper fa-3x text-muted mb-3 d-block"></i>
                                            <p class="text-muted mb-0">لا توجد بوستات حالياً</p>
                                            <a href="{{ route('admin.posts.create') }}" class="btn btn-add mt-3">
                                                <i class="fas fa-plus me-1"></i>
                                                أضف أول بوست
                                            </a>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($posts->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $posts->links() }}
                        </div>
                    @endif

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