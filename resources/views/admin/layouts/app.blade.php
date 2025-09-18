<!-- resources/views/admin/layouts/app.blade.php -->
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'SIDUMA Admin')</title>
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('asset/logo.png') }}">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <!-- DataTables CSS -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.11.5/css/dataTables.bootstrap5.min.css">
    <!-- SweetAlert2 CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.min.css">
    <!-- Chart.js -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <!-- Optional Bootstrap JS + Popper.js -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js" defer></script>
    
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
        #notifDropdown {
            width: 300px;
            max-height: 400px;
            overflow-y: auto;
            border-radius: 8px;
            box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        }

        #notifDropdown div.mb-2 {
            padding: 10px;
            border-bottom: 1px solid #f0f0f0;
        }

        #notifDropdown div.mb-2:last-child {
            border-bottom: none;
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

        .card {
            border: none;
            border-radius: 10px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.05);
            margin-bottom: 20px;
        }
        
        .card-header {
            background-color: white;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 15px 20px;
            font-weight: 600;
            border-radius: 10px 10px 0 0 !important;
        }
        
        .card-body {
            padding: 20px;
        }
        
        .btn-primary {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .btn-primary:hover {
            background-color: #0b5ed7;
            border-color: #0b5ed7;
        }
        
        .table-responsive {
            border-radius: 10px;
            overflow: hidden;
        }
        
        .table {
            margin-bottom: 0;
        }
        
        .page-item.active .page-link {
            background-color: var(--primary-color);
            border-color: var(--primary-color);
        }
        
        .badge {
            padding: 5px 10px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 500;
        }
        
        .status-checking {
            background-color: #ffc107;
            color: #212529;
        }
        
        .status-process {
            background-color: #17a2b8;
            color: white;
        }
        
        .status-selesai {
            background-color: #28a745;
            color: white;
        }
        
        .status-rejected {
            background-color: #dc3545;
            color: white;
        }
        
        .dashboard-stat-card {
            border-radius: 10px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            padding: 20px;
            transition: transform 0.3s ease;
        }
        
        .dashboard-stat-card:hover {
            transform: translateY(-5px);
        }
        
        .dashboard-stat-icon {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
            margin-bottom: 15px;
        }
        
        .dashboard-stat-value {
            font-size: 28px;
            font-weight: 700;
            margin-bottom: 5px;
        }
        
        .dashboard-stat-label {
            color: var(--secondary-color);
            font-size: 14px;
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
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar">
        <div class="sidebar-brand d-flex align-items-center justify-content-between px-3 py-2">
            <div class="d-flex align-items-center">
                <img src="{{ asset('asset/logo.png') }}" alt="Logo SIDUMA" style="height: 30px; margin-right: 10px;">
                <h4 class="mb-0 text-white">SIDUMA Admin</h4>
            </div>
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
                    <a href="{{ route('admin.pengaduan.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.pengaduan*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-bullhorn"></i></span>
                        <span class="sidebar-menu-text">Pengaduan</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.bagian-terkait.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.bagian-terkait*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-building"></i></span>
                        <span class="sidebar-menu-text">Bagian Terkait</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a  href="{{ route('admin.kontributor.index') }}"class="sidebar-menu-link {{ request()->routeIs('admin.kontributor*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-trophy"></i></span>
                        <span class="sidebar-menu-text">Top Kontributor</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a href="{{ route('admin.reviews.index') }}" class="sidebar-menu-link {{ request()->routeIs('admin.reviews*') ? 'active' : '' }}">
                        <span class="sidebar-menu-icon"><i class="fas fa-star"></i></span>
                        <span class="sidebar-menu-text">Review Pengguna</span>
                    </a>
                </li>
                <li class="sidebar-menu-item">
                    <a  href="{{ route('admin.laporan.index') }}"class="sidebar-menu-link {{ request()->routeIs('admin.laporan*') ? 'active' : '' }}">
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

        <!-- Main Content -->
        <div class="main-content" id="main-content">
            <div class="header">
                <div class="header-left">
                    <h5 class="header-title">@yield('page-title', 'Pengaduan')</h5>
                </div>
                <div class="header-right">
                    <div class="d-flex align-items-center">
                        <div class="position-relative me-3">
                            <a href="#" class="btn btn-light btn-sm position-relative" id="notifBtn">
                                <i class="fas fa-bell"></i>
                                <span class="notification-badge" id="notifCount">0</span>
                            </a>

                            <div id="notifDropdown" class="dropdown-menu shadow p-3" style="display:none; position: absolute; top: 100%; right: 0; z-index: 999;">
                                <strong class="d-block mb-2">Aktivitas Terbaru</strong>
                                <div id="notifList">
                                    <small class="text-muted">Memuat...</small>
                                </div>
                            </div>
                        </div>

                        <div class="dropdown">
                            <button class="btn btn-light btn-sm" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user me-1"></i>
                                <span>{{ Auth::guard('admin')->user()->name }}</span>
                                <i class="fas fa-chevron-down ms-1"></i>
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="dropdownMenuButton">
                                <li><a class="dropdown-item" href="{{ route('admin.profile.index') }}"><i class="fas fa-user me-2"></i>Profil</a></li>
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
            
            <!-- Content Area -->
            <div class="content">
                @yield('content')
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <!-- DataTables JS -->
    <script src="https://cdn.datatables.net/1.11.5/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.11.5/js/dataTables.bootstrap5.min.js"></script>
    <!-- SweetAlert2 JS -->
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11.0.18/dist/sweetalert2.all.min.js"></script>
    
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

        document.addEventListener('DOMContentLoaded', function () {
        const notifBtn = document.getElementById('notifBtn');
        const notifList = document.getElementById('notifList');
        const notifCount = document.getElementById('notifCount');
        const notifDropdown = document.getElementById('notifDropdown');

        function fetchAktivitas() {
            fetch('/admin/notifikasi/aktivitas')
                .then(res => res.json())
                .then(data => {
                    notifCount.textContent = data.length;

                    notifList.innerHTML = data.map(item => `
                        <div class="mb-2">
                            <i class="fas ${item.type === 'rating' ? 'fa-star text-warning' : 'fa-file-alt text-primary'} me-2"></i>
                            ${item.message}
                            <br><small class="text-muted">${item.time}</small>
                        </div>
                    `).join('');
                });
        }

        notifBtn.addEventListener('click', function (e) {
            e.preventDefault();
            notifDropdown.style.display = notifDropdown.style.display === 'block' ? 'none' : 'block';
        });

        fetchAktivitas(); // fetch on load
    });

    </script>

    @yield('scripts')
</body>
</html>