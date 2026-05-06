<!DOCTYPE html>
<html lang="ar" dir="rtl">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <title>@yield('title', 'لوحة المستخدم')</title>

    <!-- Bootstrap -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Icons -->
    <script src="https://use.fontawesome.com/releases/v6.3.0/js/all.js"></script>
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Cairo:wght@300;400;600;700&display=swap" rel="stylesheet">

    @stack('styles')

    <style>
        * {
            font-family: 'Cairo', sans-serif;
        }

        body {
            background: #f0f2f5;
            overflow-x: hidden;
        }

        #layoutSidenav {
            display: flex;
            min-height: calc(100vh - 72px);
        }

        #layoutSidenav_nav {
            width: 270px;
            transition: all 0.3s ease;
        }

        #layoutSidenav_content {
            flex-grow: 1;
            transition: margin 0.3s ease;
        }

        .sb-sidenav-toggled #layoutSidenav_nav {
            margin-right: -270px;
        }

        @media (max-width: 768px) {
            #layoutSidenav_nav {
                position: fixed;
                z-index: 1000;
                height: 100vh;
            }
        }
    </style>
</head>

<body class="sb-nav-fixed">

    <!-- Navbar -->
    @include('users.layouts.nav')

    <div id="layoutSidenav">

        <!-- Sidebar -->
        @include('users.layouts.sidebar')

        <!-- Main Content -->
        <div id="layoutSidenav_content">
            <main class="p-4">
                @yield('content')
            </main>
            
            <!-- Footer -->
            @include('users.layouts.footer')
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        document.getElementById('sidebarToggle')?.addEventListener('click', function () {
            document.body.classList.toggle('sb-sidenav-toggled');
        });
    </script>

    @stack('scripts')
</body>
</html>