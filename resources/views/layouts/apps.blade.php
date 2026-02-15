<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Hospital Center University Tlemcen</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <style>
        /* Global Styles */
        :root {
            --primary-color: #3F51B5;
            --primary-light: #C5CAE9;
            --primary-dark: #303F9F;
            --accent-color: #4CAF50;
            --text-color: #333;
            --text-light: #757575;
            --bg-light: #f8f9fa;
            --sidebar-width: 260px;
            --header-height: 70px;
            --sidebar-collapsed-width: 80px;
            --transition-speed: 0.3s;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background-color: #f5f7fb;
            color: var(--text-color);
            margin: 0;
            overflow-x: hidden;
        }

        /* Main Layout Structure */
        .wrapper {
            display: flex;
        }

        #content {
            width: calc(100% - var(--sidebar-width));
            margin-left: var(--sidebar-width);
            transition: margin-left var(--transition-speed), width var(--transition-speed);
            min-height: 100vh;
            padding-top: var(--header-height);
        }

        .wrapper.sidebar-collapsed #content {
            width: calc(100% - var(--sidebar-collapsed-width));
            margin-left: var(--sidebar-collapsed-width);
        }

        /* Header Styles */
        .top-navbar {
            position: fixed;
            top: 0;
            right: 0;
            left: var(--sidebar-width);
            height: var(--header-height);
            background-color: #fff;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
            display: flex;
            align-items: center;
            padding: 0 25px;
            z-index: 998;
            transition: left var(--transition-speed);
        }

        .wrapper.sidebar-collapsed .top-navbar {
            left: var(--sidebar-collapsed-width);
        }

        .navbar-content {
            display: flex;
            align-items: center;
            justify-content: space-between;
            width: 100%;
        }

        .navbar-logo {
            height: 40px;
            margin-right: 10px;
        }

        .navbar-brand {
            font-weight: 600;
            font-size: 1.15rem;
            color: var(--primary-dark);
            display: flex;
            align-items: center;
        }

        .navbar-toggler {
            border: none;
            background: transparent;
            padding: 0.25rem 0.5rem;
        }

        .search-bar {
            position: relative;
            margin-right: 20px;
        }

        .search-bar input {
            padding: 8px 15px 8px 40px;
            border-radius: 20px;
            border: 1px solid #e0e0e0;
            background-color: #f5f5f5;
            width: 200px;
            transition: all 0.3s;
        }

        .search-bar input:focus {
            width: 250px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            outline: none;
            border-color: var(--primary-light);
        }

        .search-bar i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-light);
        }

        .nav-user {
            display: flex;
            align-items: center;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            background-color: var(--primary-light);
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--primary-dark);
            font-weight: 600;
            margin-right: 10px;
        }

        .user-info {
            display: none;
        }

        @media (min-width: 992px) {
            .user-info {
                display: block;
            }
        }

        .user-name {
            font-weight: 600;
            font-size: 0.9rem;
            margin: 0;
        }

        .user-role {
            font-size: 0.75rem;
            color: var(--text-light);
            margin: 0;
        }

        .dropdown-toggle::after {
            display: none;
        }

        .navbar-notification {
            position: relative;
            margin-right: 20px;
        }

        .notification-badge {
            position: absolute;
            top: -5px;
            right: -5px;
            background-color: var(--accent-color);
            color: white;
            font-size: 0.6rem;
            width: 16px;
            height: 16px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        /* Sidebar Styles */
        #sidebar {
            position: fixed;
            top: 0;
            left: 0;
            bottom: 0;
            width: var(--sidebar-width);
            background-color: #fff;
            color: var(--text-color);
            transition: all var(--transition-speed) ease;
            box-shadow: 2px 0 10px rgba(0, 0, 0, 0.1);
            z-index: 999;
            overflow-y: auto;
        }

        #sidebar.active {
            width: var(--sidebar-collapsed-width);
        }

        .sidebar-header {
            padding: 15px 20px;
            background-color: var(--primary-color);
            height: var(--header-height);
            display: flex;
            align-items: center;
            justify-content: space-between;
        }

        .sidebar-brand {
            display: flex;
            align-items: center;
            color: #fff;
            text-decoration: none;
        }

        .sidebar-brand img {
            height: 35px;
            margin-right: 10px;
            transition: margin var(--transition-speed);
        }

        .sidebar-brand span {
            font-weight: 600;
            font-size: 1.2rem;
            white-space: nowrap;
            transition: opacity var(--transition-speed);
        }

        #sidebar.active .sidebar-brand span {
            opacity: 0;
            width: 0;
            display: none;
        }

        #sidebar.active .sidebar-brand img {
            margin-right: 0;
        }

        .sidebar-toggle {
            background: transparent;
            border: none;
            color: #fff;
            cursor: pointer;
            width: 30px;
            height: 30px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 4px;
            transition: background-color 0.2s;
        }

        .sidebar-toggle:hover {
            background-color: rgba(255, 255, 255, 0.1);
        }

        #sidebar.active .sidebar-toggle {
            transform: rotate(180deg);
        }

        .sidebar-menu {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .sidebar-menu-item {
            position: relative;
            margin: 2px 0;
        }

        .sidebar-menu-link {
            display: flex;
            align-items: center;
            padding: 12px 20px;
            color: var(--text-color);
            text-decoration: none;
            transition: all 0.2s;
            border-left: 3px solid transparent;
            white-space: nowrap;
        }

        .sidebar-menu-link:hover {
            background-color: rgba(63, 81, 181, 0.05);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
        }

        .sidebar-menu-link.active {
            background-color: rgba(63, 81, 181, 0.1);
            color: var(--primary-color);
            border-left-color: var(--primary-color);
            font-weight: 500;
        }

        .sidebar-menu-icon {
            font-size: 1.2rem;
            min-width: 25px;
            margin-right: 10px;
            text-align: center;
            transition: margin var(--transition-speed);
        }

        .sidebar-menu-text {
            transition: opacity var(--transition-speed);
        }

        #sidebar.active .sidebar-menu-text {
            opacity: 0;
            width: 0;
            display: none;
        }

        #sidebar.active .sidebar-menu-icon {
            margin-right: 0;
        }

        .sidebar-divider {
            height: 1px;
            background-color: #e0e0e0;
            margin: 15px 0;
        }

        .sidebar-heading {
            font-size: 0.75rem;
            text-transform: uppercase;
            color: var(--text-light);
            font-weight: 600;
            padding: 10px 20px;
            margin: 0;
            white-space: nowrap;
            transition: opacity var(--transition-speed);
        }

        #sidebar.active .sidebar-heading {
            opacity: 0;
            height: 0;
            padding: 0;
            overflow: hidden;
        }

        /* Tooltip for collapsed sidebar */
        .sidebar-tooltip {
            position: absolute;
            left: 100%;
            top: 50%;
            transform: translateY(-50%);
            background-color: #333;
            color: #fff;
            padding: 5px 10px;
            border-radius: 4px;
            font-size: 0.8rem;
            opacity: 0;
            visibility: hidden;
            transition: all 0.3s;
            z-index: 1000;
            white-space: nowrap;
            pointer-events: none;
        }

        #sidebar.active .sidebar-menu-item:hover .sidebar-tooltip {
            opacity: 1;
            visibility: visible;
            margin-left: 10px;
        }

        /* Main Content Area */
        .content-wrapper {
            padding: 20px 25px;
        }

        .page-title {
            margin-bottom: 25px;
            font-weight: 600;
            color: var(--text-color);
        }

        .card {
            border: none;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.08);
            border-radius: 8px;
            margin-bottom: 25px;
        }

        .card-header {
            background-color: #fff;
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 15px 20px;
            font-weight: 600;
        }

        .card-body {
            padding: 20px;
        }

        /* Responsive Adjustments */
        @media (max-width: 991.98px) {
            :root {
                --sidebar-width: 0px;
            }

            #sidebar {
                width: 260px; /* full width on mobile */
                left: -260px; /* hidden by default */
            }

            #sidebar.active {
                left: 0;
                width: 260px;
            }

            #content {
                width: 100%;
                margin-left: 0;
            }

            .top-navbar {
                left: 0;
            }

            .wrapper.sidebar-collapsed #content {
                width: 100%;
                margin-left: 0;
            }

            .wrapper.sidebar-collapsed .top-navbar {
                left: 0;
            }

            .sidebar-overlay {
                position: fixed;
                top: 0;
                left: 0;
                right: 0;
                bottom: 0;
                background-color: rgba(0, 0, 0, 0.5);
                z-index: 998;
                display: none;
            }

            .sidebar-overlay.active {
                display: block;
            }

            /* Don't hide text in mobile collapsed view */
            #sidebar.active .sidebar-menu-text,
            #sidebar.active .sidebar-heading,
            #sidebar.active .sidebar-brand span {
                opacity: 1;
                width: auto;
                display: block;
            }

            #sidebar.active .sidebar-brand img {
                margin-right: 10px;
            }

            #sidebar.active .sidebar-menu-icon {
                margin-right: 10px;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <div class="wrapper">
            <!-- Sidebar -->

            @include('components.parts.sidebar')

            <!-- Page Content -->
            <div id="content">
                <!-- Top Navbar -->
                <nav class="top-navbar">
                    <div class="navbar-content">
                        <div class="d-flex align-items-center">
                            <button type="button" id="mobileSidebarToggle" class="btn d-lg-none mr-3">
                                <i class="fas fa-bars"></i>
                            </button>

                            <div class="search-bar d-none d-md-block">
                                <i class="fas fa-search"></i>
                                <input type="text" placeholder="Search..." />
                            </div>
                        </div>

                        <div class="d-flex align-items-center">
                            <div class="navbar-notification">
                                <a href="#" class="btn btn-link text-secondary">
                                    <i class="fas fa-bell"></i>
                                    <span class="notification-badge">3</span>
                                </a>
                            </div>

                            <div class="dropdown">
                                <a class="nav-user dropdown-toggle" href="#" role="button" id="userDropdown" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                    <div class="user-avatar">
                                        <i class="fas fa-user"></i>
                                    </div>
                                    <div class="user-info">
                                        <p class="user-name">Admin User</p>
                                        <p class="user-role">Administrator</p>
                                    </div>
                                </a>
                                <div class="dropdown-menu dropdown-menu-right" aria-labelledby="userDropdown">
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-user mr-2"></i> Profile
                                    </a>
                                    <a class="dropdown-item" href="#">
                                        <i class="fas fa-cog mr-2"></i> Settings
                                    </a>
                                    <div class="dropdown-divider"></div>
                                    @auth
                                    <form action="{{ route('logout') }}" method="POST">
                                        @csrf
                                        <button type="submit" class="dropdown-item">
                                            <i class="fas fa-sign-out-alt mr-2"></i> Logout
                                        </button>
                                    </form>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </nav>

                <!-- Main Content -->
                <div class="content-wrapper">
                    @yield('content')
                </div>
            </div>
        </div>

        <!-- Mobile Sidebar Overlay -->
        <div class="sidebar-overlay"></div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>

    <script>
        $(document).ready(function () {
            // Desktop sidebar toggle
            $('#sidebarCollapseBtn').on('click', function () {
                $('#sidebar').toggleClass('active');
                $('.wrapper').toggleClass('sidebar-collapsed');
            });

            // Mobile sidebar toggle
            $('#mobileSidebarToggle').on('click', function () {
                $('#sidebar').addClass('active');
                $('.sidebar-overlay').addClass('active');
            });

            // Close sidebar when clicking on overlay
            $('.sidebar-overlay').on('click', function () {
                $('#sidebar').removeClass('active');
                $('.sidebar-overlay').removeClass('active');
            });

            // Set active menu item
            $('.sidebar-menu-link').on('click', function() {
                $('.sidebar-menu-link').removeClass('active');
                $(this).addClass('active');
            });

            // Function for delete confirmation
            function setDeleteAction(url) {
                document.getElementById('deleteForm').action = url;
            }
        });
    </script>
</body>
</html>
