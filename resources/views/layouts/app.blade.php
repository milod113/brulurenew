<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>Your Application</title>

    <!-- Bootstrap 5 and FontAwesome -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('css/sidebar1.css') }}">

    <style>
        html, body {
            height: 100%;
            margin: 0;
            overflow-x: hidden;
        }

        body {
            font-family: 'Segoe UI', sans-serif;
            background-color: #f4f6f9;
        }

        .wrapper {
            display: flex;
            flex-direction: row;
            min-height: 100vh;
        }

        #sidebar {
            width: 250px;
            background-color: #212529;
            color: #fff;
            transition: margin 0.3s;
            flex-shrink: 0;
        }

        #sidebar .sidebar-header {
            padding: 1.5rem;
            font-size: 1.25rem;
            background: #343a40;
            text-align: center;
            color: white;
            font-weight: bold;
        }

        #sidebar ul.components {
            padding: 0;
            list-style: none;
        }

        #sidebar ul li a {
            padding: 15px 20px;
            display: block;
            color: #cfcfcf;
            text-decoration: none;
            transition: 0.3s;
        }

        #sidebar ul li a:hover {
            background-color: #495057;
            color: #fff;
        }

        #sidebar.active {
            margin-left: -250px;
        }

        #content {
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            overflow: auto;
            max-height: 100vh;
        }

        .navbar {
            background-color: #ffffff;
            border-bottom: 1px solid #dee2e6;
            padding: 1rem;
        }

        .navbar-brand {
            display: flex;
            align-items: center;
            font-weight: bold;
            color: #212529;
        }

        .navbar-brand img {
            height: 40px;
            margin-right: 10px;
        }

        .btn-toggle {
            background-color: transparent;
            border: none;
            font-size: 1.5rem;
            margin-right: 15px;
            color: #212529;
        }

        .main-content {
            padding: 20px;
            overflow-y: auto;
        }

        @media (max-width: 768px) {
            #sidebar {
                position: absolute;
                z-index: 1030;
                height: 100%;
            }

            #sidebarCollapse {
                position: fixed;
                top: 15px;
                left: 15px;
                z-index: 1040;
            }
        }
    </style>
</head>
<body>
    <div id="app">
        <div class="wrapper">
            <!-- Sidebar -->
            <nav id="sidebar">
                <div class="sidebar-header">
                    <h3>Menu</h3>
                </div>
                @include('components.parts.sidebar')
            </nav>

            <!-- Page Content -->
            <div id="content">
                <nav class="navbar navbar-expand-lg navbar-light bg-light">
                    <div class="container-fluid">
                        <button type="button" id="sidebarCollapse" class="btn btn-info">
                            <i class="fas fa-align-left"></i>
                            <span>Toggle Sidebar</span>
                        </button>

                        <button class="navbar-toggler d-lg-none" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent">
                            <span class="navbar-toggler-icon"></span>
                        </button>

                        <div class="collapse navbar-collapse" id="navbarSupportedContent">
                            <ul class="navbar-nav ms-auto align-items-center">

                                <!-- Notification Icon -->
                                @auth
                                <li class="nav-item dropdown me-3">
                                    <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-bell"></i>
                                        @if(Auth::user()->unreadNotifications->count())
                                            <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger">
                                                {{ Auth::user()->unreadNotifications->count() }}
                                                <span class="visually-hidden">unread notifications</span>
                                            </span>
                                        @endif
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="notificationDropdown">
                                        @forelse(Auth::user()->unreadNotifications as $notification)
                                            <li class="dropdown-item">
                                                {{ $notification->data['motif_sortie'] ?? 'New sortie notification' }}
                                                <br><small class="text-muted">{{ $notification->created_at->diffForHumans() }}</small>
                                            </li>
                                        @empty
                                            <li class="dropdown-item text-muted">No new notifications</li>
                                        @endforelse
                                    </ul>
                                </li>

                                <!-- User Dropdown -->
                                <li class="nav-item dropdown">
                                    <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        {{ Auth::user()->name }}
                                    </a>
                                    <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="userDropdown">
                                        <li>
                                            <form action="{{ route('logout') }}" method="POST" style="display: inline;">
                                                @csrf
                                                <button type="submit" class="dropdown-item">Logout</button>
                                            </form>
                                        </li>
                                    </ul>
                                </li>
                                @endauth

                            </ul>
                        </div>
                    </div>
                </nav>

                <div class="main-content">
                    <div class="container mt-3">
                        @if(session('success'))
                            <div class="alert alert-success alert-dismissible fade show" role="alert">
                                {{ session('success') }}
                                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                            </div>
                        @endif

                        @yield('content')
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <script src="{{ asset('js/sidebar.js') }}"></script>
    <script>
        function setDeleteAction(url) {
            document.getElementById('deleteForm').action = url;
        }

        $(document).ready(function () {
            $('#sidebarCollapse').on('click', function () {
                $('#sidebar').toggleClass('active');
            });
        });
    </script>
</body>
</html>
