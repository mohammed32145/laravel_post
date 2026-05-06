@extends('users.layouts.app')

@section('title', 'لوحة التحكم')

@section('content')
<div class="container-fluid px-4">
    <!-- Welcome Card -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 15px;">
                <div class="card-body text-white p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h2 class="mb-2">
                                <i class="fas fa-hand-peace me-2"></i>
                                مرحباً {{ auth()->user()->name }}!
                            </h2>
                            <p class="mb-0 opacity-75">
                                هذه هي لوحة التحكم الخاصة بك. يمكنك من هنا إدارة بوستاتك.
                            </p>
                        </div>
                        <div>
                            <i class="fas fa-chart-line fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-4">
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">إجمالي البوستات</h6>
                            <h2 class="mb-0">{{ auth()->user()->posts()->count() }}</h2>
                        </div>
                        <div class="stat-icon bg-primary">
                            <i class="fas fa-newspaper fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">المنشورة</h6>
                            <h2 class="mb-0">{{ auth()->user()->posts()->where('status', 'published')->count() }}</h2>
                        </div>
                        <div class="stat-icon bg-success">
                            <i class="fas fa-check-circle fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-0 shadow-sm stat-card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <h6 class="text-muted mb-1">المسودات</h6>
                            <h2 class="mb-0">{{ auth()->user()->posts()->where('status', 'draft')->count() }}</h2>
                        </div>
                        <div class="stat-icon bg-warning">
                            <i class="fas fa-pencil-alt fa-2x text-white"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- User Info Card -->
    <div class="card border-0 shadow-sm">
        <div class="card-header bg-white py-3">
            <h5 class="mb-0">
                <i class="fas fa-user-circle text-primary me-2"></i>
                معلومات حسابي
            </h5>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">الاسم الكامل</label>
                    <p class="fw-bold mb-0">{{ auth()->user()->name }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">البريد الإلكتروني</label>
                    <p class="fw-bold mb-0">{{ auth()->user()->email }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">عضو منذ</label>
                    <p class="fw-bold mb-0">{{ auth()->user()->created_at->format('Y-m-d') }}</p>
                </div>
                <div class="col-md-6 mb-3">
                    <label class="text-muted small">الصلاحية</label>
                    <p class="fw-bold mb-0">
                        @if(auth()->user()->role == 'admin')
                            <span class="badge bg-danger">أدمن</span>
                        @else
                            <span class="badge bg-success">مستخدم</span>
                        @endif
                    </p>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .stat-card {
        transition: transform 0.3s ease;
        border-radius: 15px;
    }
    .stat-card:hover {
        transform: translateY(-5px);
    }
    .stat-icon {
        width: 50px;
        height: 50px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
    }
    .bg-primary { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .bg-success { background: linear-gradient(135deg, #28a745 0%, #20c997 100%); }
    .bg-warning { background: linear-gradient(135deg, #ffc107 0%, #ff9800 100%); }
</style>
@endsection