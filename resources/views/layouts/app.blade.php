<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>ShopEasy Admin Panel</title>

    <meta name="wishlist-url" content="{{ route('wishlist') }}">

    <!-- Bootstrap & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" crossorigin="anonymous">
    
    @stack('styles')

    <style>
        :root {
            --sidebar-width: 250px;
            --topbar-height: 60px;
        }

        body {
            margin: 0;
            padding: 0;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Oxygen, Ubuntu, Cantarell, 'Open Sans', 'Helvetica Neue', sans-serif;
            overflow-x: hidden;
        }

        /* Sidebar Styles */
        .sidebar {
            width: var(--sidebar-width);
            height: 100vh;
            position: fixed;
            top: 0;
            left: 0;
            background-color: #343a40;
            color: white;
            transition: all 0.3s ease;
            padding-top: 20px;
            box-shadow: 2px 0 10px rgba(0,0,0,0.1);
            z-index: 1000;
            overflow-y: auto;
        }

        .sidebar.collapsed {
            transform: translateX(calc(-1 * var(--sidebar-width)));
        }

        .sidebar-item {
            display: flex;
            align-items: center;
            color: rgba(255,255,255,0.8);
            padding: 12px 20px;
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            position: relative;
        }

        .sidebar-item:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid #4e73df;
        }

        .sidebar-item.active {
            background-color: rgba(255,255,255,0.1);
            color: white;
            border-left: 3px solid #4e73df;
        }

        .sidebar-item i {
            margin-right: 10px;
            width: 20px;
            text-align: center;
        }

        .dropdown-toggle::after {
            display: inline-block;
            margin-left: auto;
            vertical-align: middle;
            transition: transform 0.2s ease;
            border: none;
            font-family: "bootstrap-icons";
            content: "\F282";
            font-size: 0.8rem;
        }

        .dropdown-toggle[aria-expanded="true"]::after {
            transform: rotate(180deg);
        }

        .sidebar-dropdown {
            padding: 0;
            background-color: rgba(0, 0, 0, 0.1);
            list-style: none;
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .sidebar-dropdown.show {
            max-height: 500px;
        }

        .sidebar-dropdown-item {
            padding: 10px 20px 10px 50px;
            color: rgba(255,255,255,0.8);
            display: block;
            text-decoration: none;
            transition: all 0.2s;
        }

        .sidebar-dropdown-item:hover {
            background-color: rgba(255,255,255,0.1);
            color: white;
        }

        .sidebar-dropdown-item.active {
            color: white;
            background-color: rgba(255,255,255,0.15);
        }

        /* Topbar Styles */
        .topbar {
            position: fixed;
            height: var(--topbar-height);
            top: 0;
            left: var(--sidebar-width);
            right: 0;
            background-color: white;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            padding: 0 1rem;
            display: flex;
            align-items: center;
            z-index: 900;
            transition: left 0.3s ease;
        }

        .topbar.collapsed {
            left: 0;
        }

        .hamburger-btn {
            border: none;
            background: none;
            font-size: 1.5rem;
            color: #4e73df;
            cursor: pointer;
            margin-right: 15px;
        }

        .user-menu {
            margin-left: auto;
        }

        /* Profile Dropdown Styles */
        .profile-dropdown {
            display: flex;
            align-items: center;
            cursor: pointer;
            transition: all 0.3s ease;
            padding: 8px 12px;
            border-radius: 4px;
        }

        .profile-dropdown:hover {
            background-color: rgba(78, 115, 223, 0.1);
        }

        .profile-avatar {
            width: 36px;
            height: 36px;
            border-radius: 50%;
            background-color: #4e73df;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 14px;
            margin-left: 8px;
        }

        .profile-name {
            font-weight: 500;
            color: #5a5c69;
            margin-right: 8px;
            font-size: 0.875rem;
        }

        .profile-dropdown-menu {
            border: none;
            box-shadow: 0 0.15rem 1.5rem 0 rgba(58, 59, 69, 0.2);
            border-radius: 0.35rem;
            padding: 0.5rem 0;
            min-width: 220px;
        }

        .profile-dropdown-header {
            display: flex;
            flex-direction: column;
            align-items: center;
            padding: 1rem;
            border-bottom: 1px solid #f8f9fc;
        }

        .profile-dropdown-avatar {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background-color: #4e73df;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            font-weight: 600;
            font-size: 24px;
            margin-bottom: 10px;
        }

        .profile-dropdown-name {
            font-weight: 600;
            color: #5a5c69;
            margin-bottom: 3px;
        }

        .profile-dropdown-email {
            color: #858796;
            font-size: 0.8rem;
        }

        .profile-dropdown-item {
            padding: 0.5rem 1.5rem;
            color: #5a5c69;
            display: flex;
            align-items: center;
            transition: all 0.2s;
        }

        .profile-dropdown-item i {
            margin-right: 10px;
            color: #d1d3e2;
            width: 20px;
            text-align: center;
        }

        .profile-dropdown-item:hover {
            background-color: #f8f9fc;
            color: #4e73df;
        }

        .profile-dropdown-item:hover i {
            color: #4e73df;
        }

        .profile-dropdown-divider {
            margin: 0.5rem 0;
            border-top: 1px solid #f8f9fc;
        }

        /* Main Content Styles */
        .main-content {
            margin-top: var(--topbar-height);
            margin-left: var(--sidebar-width);
            padding: 20px;
            transition: margin-left 0.3s ease;
            background-color: #f8f9fc;
            min-height: calc(100vh - var(--topbar-height));
        }

        .main-content.collapsed {
            margin-left: 0;
        }

        /* Responsive Styles */
        @media (max-width: 992px) {
            .sidebar {
                transform: translateX(calc(-1 * var(--sidebar-width)));
            }
            
            .sidebar.show {
                transform: translateX(0);
            }

            .topbar {
                left: 0;
            }

            .main-content {
                margin-left: 0;
            }
        }

        /* Overlay for mobile */
        .sidebar-overlay {
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 999;
            opacity: 0;
            visibility: hidden;
            transition: opacity 0.3s ease, visibility 0.3s ease;
        }

        .sidebar-overlay.show {
            opacity: 1;
            visibility: visible;
        }

        /* Auth Pages Specific Styles */
        .auth-card {
            border: none;
            box-shadow: 0 0.15rem 1.75rem 0 rgba(58, 59, 69, 0.15);
            margin-top: 5rem;
        }

        .auth-card .card-header {
            background-color: #4e73df;
            color: white;
            font-weight: bold;
            text-align: center;
            padding: 1rem;
            font-size: 1.25rem;
        }

        .auth-card .btn-primary {
            background-color: #4e73df;
            border-color: #4e73df;
        }

        .auth-card .btn-primary:hover {
            background-color: #3a5ccc;
            border-color: #3a5ccc;
        }

        .auth-page {
            background-color: #f8f9fc;
            height: 100vh;
        }

        /* Custom sidebar dropdown container */
        .sidebar-dropdown-container {
            margin-bottom: 5px;
        }
    </style>
</head>
<body class="@if(Request::is('login', 'register')) auth-page @endif">

    @guest
        <!-- Original Layout for Login/Register -->
        <nav class="navbar navbar-expand-lg bg-light">
            <div class="container">
                <a class="navbar-brand" href="{{ URL('/') }}">ShopEasy</a>
                <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNavDropdown" aria-controls="navbarNavDropdown" aria-expanded="false" aria-label="Toggle navigation">
                    <span class="navbar-toggler-icon"></span>
                </button>
                <div class="collapse navbar-collapse" id="navbarNavDropdown">
                    <ul class="navbar-nav ms-auto">
                        @guest
                            <li class="nav-item">
                                <a class="nav-link {{ (request()->is('login')) ? 'active' : '' }}" href="{{ route('login') }}">Login</a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link {{ (request()->is('register')) ? 'active' : '' }}" href="{{ route('register') }}">Register</a>
                            </li>
                        @endguest
                    </ul>
                </div>
            </div>
        </nav>

        <div class="container">
            @yield('content')
        </div>
    @else
        <!-- Admin Panel Layout for Authenticated Users -->
        <!-- Sidebar - Visible by default -->
        <div class="sidebar" id="sidebar">
            <div class="text-center py-3 mb-4">
                <h4 class="text-white">ShopEasy</h4>
            </div>

            <a href="{{ route('home') }}" class="sidebar-item {{ (request()->is('home')) ? 'active' : '' }}">
                <i class="bi bi-speedometer2"></i> Dashboard
            </a>

            <div class="sidebar-dropdown-container">
                <a class="sidebar-item dropdown-toggle" href="#" role="button" id="adminDropdown">
                    <i class="bi bi-person-badge"></i> Admin
                </a>
                <ul class="sidebar-dropdown" id="adminDropdownMenu">
                    <li><a class="sidebar-dropdown-item" href="#">Users</a></li>
                    <li><a class="sidebar-dropdown-item" href="#">Roles</a></li>
                    <li><a class="sidebar-dropdown-item" href="#">Permissions</a></li>
                </ul>
            </div>

            <!-- Products Dropdown -->
            <div class="sidebar-dropdown-container">
                <div class="sidebar-dropdown-container">
                    <a href="{{ route('products.index') }}" class="sidebar-item {{ (request()->is('products*')) ? 'active' : '' }}">
                        <i class="bi bi-box-seam"></i> Products
                    </a>
                </div>

                <div class="sidebar-dropdown-container">
                    <a href="{{ route('categories.index') }}" class="sidebar-item {{ (request()->is('categories*')) ? 'active' : '' }}">
                        <i class="bi bi-tags"></i> Categories
                    </a>
                </div>
                <!--a href="{{ route('products.index') }}" class="sidebar-item {{ (request()->is('products*')) ? 'active' : '' }}">
                    <i class="bi bi-box-seam"></i> Products
                </a>
                <a class="sidebar-item dropdown-toggle" href="#" role="button" id="categoriesDropdown">
                    <i class="bi bi-tags"></i> Categories
                </a>
                <ul class="sidebar-dropdown" id="categoriesDropdownMenu">
                    <li>
                        <a class="sidebar-dropdown-item {{ (request()->is('tech*')) ? 'active' : '' }}" href="{{ route('tech') }}">
                            Tech
                        </a>
                    </li>
                    <li>
                        <a class="sidebar-dropdown-item {{ (request()->is('fashion*')) ? 'active' : '' }}" href="{{ route('fashion') }}">
                            Fashion
                        </a>
                    </li>
                </ul-->
            </div>
            
            <a href="#" class="sidebar-item">
                <i class="bi bi-question-circle"></i> Helpers
            </a>
        </div>

        <!-- Overlay for mobile sidebar -->
        <div class="sidebar-overlay" id="sidebarOverlay"></div>

        <!-- Topbar -->
        <div class="topbar" id="topbar">
            <button class="hamburger-btn" id="hamburgerBtn">
                <i class="bi bi-list"></i>
            </button>
            <div class="user-menu">
                <div class="dropdown">
                    <div class="profile-dropdown" data-bs-toggle="dropdown" aria-expanded="false">
                        <span class="profile-name">{{ Auth::user()->name }}</span>
                        <div class="profile-avatar">
                            {{ substr(Auth::user()->name, 0, 1) }}
                        </div>
                    </div>
                    <ul class="dropdown-menu dropdown-menu-end profile-dropdown-menu">
                        <li class="profile-dropdown-header">
                            <div class="profile-dropdown-avatar">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="profile-dropdown-name">{{ Auth::user()->name }}</div>
                            <div class="profile-dropdown-email">{{ Auth::user()->email }}</div>
                        </li>
                        <li><hr class="profile-dropdown-divider"></li>
                        <li>
                            <a class="profile-dropdown-item" href="#">
                                <i class="bi bi-person"></i> Profile
                            </a>
                        </li>
                        <li>
                            <a class="profile-dropdown-item" href="#">
                                <i class="bi bi-gear"></i> Settings
                            </a>
                        </li>
                        <li><hr class="profile-dropdown-divider"></li>
                        <li>
                            <a class="profile-dropdown-item" href="{{ route('logout') }}"
                               onclick="event.preventDefault();
                                             document.getElementById('logout-form').submit();">
                                <i class="bi bi-box-arrow-right"></i> Logout
                            </a>
                            <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                                @csrf
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="main-content" id="mainContent">
            <div class="content-container">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')    
            </div>
        </div>
    @endguest

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    
    @auth
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const hamburgerBtn = document.getElementById('hamburgerBtn');
            const sidebar = document.getElementById('sidebar');
            const mainContent = document.getElementById('mainContent');
            const topbar = document.getElementById('topbar');
            const sidebarOverlay = document.getElementById('sidebarOverlay');
            const adminDropdown = document.getElementById('adminDropdown');
            const adminDropdownMenu = document.getElementById('adminDropdownMenu');
            const categoriesDropdown = document.getElementById('categoriesDropdown');
            const categoriesDropdownMenu = document.getElementById('categoriesDropdownMenu');

            // Toggle sidebar on hamburger button click
            hamburgerBtn.addEventListener('click', function(e) {
                e.stopPropagation();
                
                // Toggle collapsed state for all elements
                sidebar.classList.toggle('collapsed');
                mainContent.classList.toggle('collapsed');
                topbar.classList.toggle('collapsed');
                
                // Toggle overlay on mobile
                if (window.innerWidth <= 992) {
                    sidebarOverlay.classList.toggle('show');
                }
            });

            // Close sidebar when clicking outside on mobile
            sidebarOverlay.addEventListener('click', function() {
                sidebar.classList.add('collapsed');
                mainContent.classList.add('collapsed');
                topbar.classList.add('collapsed');
                sidebarOverlay.classList.remove('show');
            });

            // Close sidebar when clicking on a link (except dropdown toggle)
            document.querySelectorAll('.sidebar-item').forEach(item => {
                if (!item.classList.contains('dropdown-toggle')) {
                    item.addEventListener('click', function(e) {
                        if (window.innerWidth <= 992) {
                            sidebar.classList.add('collapsed');
                            mainContent.classList.add('collapsed');
                            topbar.classList.add('collapsed');
                            sidebarOverlay.classList.remove('show');
                        }
                    });
                }
            });

            // Custom dropdown toggle for admin sidebar
            adminDropdown.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                adminDropdownMenu.classList.toggle('show');
                adminDropdown.setAttribute('aria-expanded', 
                    adminDropdownMenu.classList.contains('show'));
            });

            // Custom dropdown toggle for categories sidebar
            categoriesDropdown.addEventListener('click', function(e) {
                e.preventDefault();
                e.stopPropagation();
                categoriesDropdownMenu.classList.toggle('show');
                categoriesDropdown.setAttribute('aria-expanded', 
                    categoriesDropdownMenu.classList.contains('show'));
            });

            // Close dropdowns when clicking outside
            document.addEventListener('click', function(e) {
                if (!adminDropdown.contains(e.target) && !adminDropdownMenu.contains(e.target)) {
                    adminDropdownMenu.classList.remove('show');
                    adminDropdown.setAttribute('aria-expanded', 'false');
                }
                
                if (!categoriesDropdown.contains(e.target) && !categoriesDropdownMenu.contains(e.target)) {
                    categoriesDropdownMenu.classList.remove('show');
                    categoriesDropdown.setAttribute('aria-expanded', 'false');
                }
            });

            // Handle window resize
            function handleResize() {
                if (window.innerWidth > 992) {
                    // Desktop view - ensure overlay is hidden
                    sidebarOverlay.classList.remove('show');
                } else {
                    // Mobile view - ensure proper collapsed state
                    if (!sidebar.classList.contains('collapsed')) {
                        sidebarOverlay.classList.add('show');
                    }
                }
            }

            // Initial check
            handleResize();

            // Add resize listener
            window.addEventListener('resize', handleResize);
        });
    </script>
    @endauth
</body>
</html>