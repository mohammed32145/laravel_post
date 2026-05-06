<div id="layoutSidenav_nav" style="background: linear-gradient(180deg, #1e2a3a 0%, #0f172a 100%); box-shadow: 2px 0 10px rgba(0,0,0,0.1);">
    <div class="d-flex flex-column h-100">
        <div class="flex-grow-1 p-3">
            <div class="text-center mb-4">
                <div style="width: 80px; height: 80px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); border-radius: 50%; display: inline-flex; align-items: center; justify-content: center; margin-bottom: 10px;">
                    <i class="fas fa-user fa-3x text-white"></i>
                </div>
                <h5 class="text-white mt-2">{{ auth()->user()->name ?? 'User' }}</h5>
                <span class="badge bg-success">{{ auth()->user()->role ?? 'user' }}</span>
            </div>

            <hr style="border-color: rgba(255,255,255,0.1);">

            <div class="sidebar-header text-white-50 small mb-2">
                <i class="fas fa-home me-1"></i> الرئيسية
            </div>
            <a href="{{ route('user.dashboard') }}" class="sidebar-link {{ request()->routeIs('user.dashboard') ? 'active' : '' }}">
                <i class="fas fa-tachometer-alt"></i>
                <span>لوحة التحكم</span>
            </a>

            <div class="sidebar-header text-white-50 small mt-3 mb-2">
                <i class="fas fa-newspaper me-1"></i> المحتوى
            </div>
            <a href="{{ route('my_posts') }}" class="sidebar-link {{ request()->routeIs('user.my_posts') ? 'active' : '' }}">
                <i class="fas fa-newspaper"></i>
                <span>بوستاتي</span>
            </a>
            <a href="{{ route('create_post_user') }}" class="sidebar-link">
                <i class="fas fa-plus-circle"></i>
                <span>إضافة بوست</span>
            </a>
        </div>

        <div class="p-3 text-center text-white-50 small border-top" style="border-color: rgba(255,255,255,0.1) !important;">
            <i class="fas fa-user-check me-1"></i>
            مرحباً بك
        </div>
    </div>
</div>

<style>
    .sidebar-link {
        display: flex;
        align-items: center;
        gap: 12px;
        padding: 10px 1rem;
        color: #e0e0e0;
        text-decoration: none;
        transition: all 0.3s ease;
        margin: 4px 0;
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
</style>