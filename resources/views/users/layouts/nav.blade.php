<nav class="navbar navbar-dark navbar-expand px-3" style="background: linear-gradient(135deg, #1e2a3a 0%, #0d1b2a 100%); box-shadow: 0 2px 15px rgba(0,0,0,0.2);">
    <div class="d-flex align-items-center">
        <button class="btn text-white" id="sidebarToggle">
            <i class="fas fa-bars fa-lg"></i>
        </button>
        <span class="navbar-brand ms-3">
            <i class="fas fa-user-circle me-2"></i>
            لوحة المستخدم
        </span>
    </div>

    <div class="ms-auto">
        <div class="dropdown">
            <a class="text-white dropdown-toggle d-flex align-items-center" href="#" data-bs-toggle="dropdown" style="background: rgba(255,255,255,0.1); border-radius: 20px; padding: 8px 16px; text-decoration: none;">
                <i class="fas fa-user-circle fa-lg me-2"></i>
                <span>{{ auth()->user()->name ?? 'User' }}</span>
            </a>
            <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                <li>
                    <a class="dropdown-item py-2" href="{{ route('user.dashboard') }}">
                        <i class="fas fa-tachometer-alt me-2"></i>لوحة التحكم
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="{{ route('my_posts') }}">
                        <i class="fas fa-newspaper me-2"></i>بوستاتي
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <a class="dropdown-item py-2 text-danger" href="#"
                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                        <i class="fas fa-sign-out-alt me-2"></i>تسجيل خروج
                    </a>
                </li>
            </ul>
            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">@csrf</form>
        </div>
    </div>
</nav>