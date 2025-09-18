<!-- resources/views/admin/layouts/sidebar.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIDUMA Admin</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Custom CSS -->
    <style>
        :root {
            --primary-color: #0d6efd;
            --secondary-color: #6c757d;
            --light-color: #f8f9fa;
            --dark-color: #212529;
            --sidebar-width: 280px;
            --header-height: 60px;
        }
        
        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f8fa;
            overflow-x: hidden;
        }
        
        .admin-wrapper {
            display: flex;
            min-height: 100vh;
        }
        
        .sidebar {
            width: var(--sidebar-width);
            background: linear-gradient(135deg, #0d47a1, #1565c0);
            color: white;
            position: fixed;
            height: 100vh;
            z-index: 1000;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
            transition: all 0.3s ease;
        }
        
        .sidebar.collapsed {
            width: 70px;
        }
        
        .sidebar-brand {
            height: var(--header-height);
            padding: 1rem;
            display: flex;
            align-items: center;
            justify-content: space-between;
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        }
        
        .sidebar-brand img {
            height: 40px;
        }
        
        .sidebar-brand h4 {
            margin: 0;
            font-weight: 700;
            font-size: 1.2rem;
            color: white;
            white-space: nowrap;
            overflow: hidden;
        }
        
        .sidebar-toggle {
            cursor: pointer;
            font-size: 1.2rem;
            color: white;
        }
        
        .sidebar-menu {
            padding: 1rem 0;
            list-style: none;
            margin: 0;
        }
        
        .sidebar-menu-item {
            padding: 0;
            margin-bottom: 5px;
        }
        
        .sidebar-menu-link {
            display: flex;
            align-items: center;
            padding: 0.8rem 1.5rem;
            color: rgba(255, 255, 255, 0.85);
            text-decoration: none;
            border-left: 4px solid transparent;
            transition: all 0.3s ease;
        }
        
        .sidebar-menu-link:hover,
        .sidebar-menu-link.active {
            color: white;
            background-color: rgba(255, 255, 255, 0.1);
            border-left: 4px solid white;
        }
        
        .sidebar-menu-icon {
            margin-right: 15px;
            font-size: 1.2rem;
            width: 20px;
            text-align: center;
            transition: margin 0.3s ease;
        }
        
        .sidebar.collapsed .sidebar-menu-icon {
            margin-right: 0;
        }
        
        .sidebar-menu-text {
            transition: opacity 0.2s ease;
            white-space: nowrap;
        }
        
        .sidebar.collapsed .sidebar-menu-text {
            opacity: 0;
            width: 0;
            display: none;
        }

        .sidebar.collapsed .sidebar-brand h4 {
            opacity: 0;
            width: 0;
            display: none;
        }
        
        .sidebar-user {
            padding: 1rem;
            border-top: 1px solid rgba(255, 255, 255, 0.1);
            margin-top: auto;
            display: flex;
            align-items: center;
            position: absolute;
            bottom: 0;
            width: 100%;
            background: rgba(0, 0, 0, 0.1);
        }
        
        .sidebar-user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            overflow: hidden;
            margin-right: 10px;
            background-color: rgba(255, 255, 255, 0.2);
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .sidebar-user-info {
            flex-grow: 1;
            transition: opacity 0.2s ease;
        }
        
        .sidebar.collapsed .sidebar-user-info {
            opacity: 0;
            width: 0;
            display: none;
        }
        
        .sidebar-user-name {
            margin: 0;
            font-size: 0.9rem;
            font-weight: 600;
        }
        
        .sidebar-user-role {
            margin: 0;
            font-size: 0.8rem;
            opacity: 0.8;
        }
        
        .main-content {
            flex-grow: 1;
            margin-left: var(--sidebar-width);
            padding: 1rem;
            transition: margin-left 0.3s ease;
        }
        
        .main-content.expanded {
            margin-left: 70px;
        }
        
        .header {
            height: var(--header-height);
            background-color: white;
            display: flex;
            align-items: center;
            justify-content: space-between;
            padding: 0 1.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
            margin-bottom: 1.5rem;
            border-radius: 8px;
        }
        
        .header-left {
            display: flex;
            align-items: center;
        }
        
        .header-title {
            margin: 0;
            font-size: 1.2rem;
            font-weight: 600;
        }
        
        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: #dc3545;
            color: white;
            border-radius: 50%;
            width: 18px;
            height: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.7rem;
            font-weight: 600;
        }

        @media (max-width: 768px) {
            .sidebar {
                width: 70px;
            }
            
            .sidebar-menu-text,
            .sidebar-user-info,
            .sidebar-brand h4 {
                opacity: 0;
                width: 0;
                display: none;
            }
            
            .sidebar-menu-icon {
                margin-right: 0;
            }
            
            .main-content {
                margin-left: 70px;
            }
        }
    </style>
</head>
<body>
    <div class="admin-wrapper">
        <aside class="sidebar" id="sidebar">
            <div class="sidebar-brand">
                <h4>SIDUMA Admin</h4>
                <div class="sidebar-toggle" id="sidebar-toggle">
                    <i class="fas fa-bars"></i>
                </div>
            </div>
            
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.dashboard') }}" class="sidebar-menu-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-tachometer-alt"></i></span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.pengaduan') }}" class="sidebar-menu-link {{ request()->routeIs('admin.pengaduan*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-bullhorn"></i></span>
                        <span class="sidebar-menu-text">Pengaduan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.bagian-terkait') }}" class="sidebar-menu-link {{ request()->routeIs('admin.bagian-terkait*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-building"></i></span>
                        <span class="sidebar-menu-text">Bagian Terkait</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.kontributor') }}" class="sidebar-menu-link {{ request()->routeIs('admin.kontributor*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-trophy"></i></span>
                        <span class="sidebar-menu-text">Top Kontributor</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.laporan') }}" class="sidebar-menu-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-file-alt"></i></span>
                        <span class="sidebar-menu-text">Laporan</span>
                    </a>
                </li>
            </ul>
            
            <div class="sidebar-user">
                <div class="sidebar-user-avatar">
                    <i class="fas fa-user"></i>
                </div>
                <div class="sidebar-user-info">
                    <h6 class="sidebar-user-name">{{ Auth::guard('admin')->user()->name }}</h6>
                    <p class="sidebar-user-role">Administrator</p>
                </div>
                <a href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();" class="text-white ms-2">
                    <i class="fas fa-sign-out-alt"></i>
                </a>
                <form id="logout-form" action="{{ route('admin.logout') }}" method="POST" style="display: none;">
                    @csrf
                </form>
            </div>
        </aside>

        <div class="main-content" id="main-content">
            <div class="header">
                <div class="header-left">
                    <h5 class="header-title">@yield('page-title', 'Dashboard')</h5>
                </div>
                <div class="header-right">
                    <div class="d-flex align-items-center">
                        <div class="position-relative me-3">
                            <a href="#" class="btn btn-light btn-sm position-relative">
                                <i class="fas fa-bell"></i>
                                <span class="notification-badge">3</span>
                            </a>
                        </div>
                        <div class="dropdown">
                            <button class="btn btn-light btn-sm" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i>
                                <span>{{ Auth::guard('admin')->user()->name }}</span>
                                <i class="fas fa-chevron-down ms-1"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user me-2"></i>Profil</a></li>
                                <li><a class="dropdown-item" href="#"><i class="fas fa-cog me-2"></i>Pengaturan</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('admin.logout') }}" onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <script>
        $(document).ready(function() {
            // Sidebar toggle
            $('#sidebar-toggle').on('click', function() {
                $('#sidebar').toggleClass('collapsed');
                $('#main-content').toggleClass('expanded');
            });
            
            // Responsive behavior
            function checkWidth() {
                if ($(window).width() < 768) {
                    $('#sidebar').addClass('collapsed');
                    $('#main-content').addClass('expanded');
                } else {
                    $('#sidebar').removeClass('collapsed');
                    $('#main-content').removeClass('expanded');
                }
            }
            
            // Check on load
            checkWidth();
            
            // Check on resize
            $(window).resize(function() {
                checkWidth();
            });
        });
    </script>
</body>
</html>