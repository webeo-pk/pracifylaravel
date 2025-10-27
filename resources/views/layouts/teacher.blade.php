<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Pracify Teacher</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('teacher.dashboard') }}">
                <img src="{{ asset('img/edu-logo.png') }}" height="25px" width="25px" alt="Pracify Teacher" class="me-2">
                <span class="font-bold">Pracify Teacher</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('teacher.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="text-white me-3">
                        <i class="fas fa-coins me-1"></i> 
                        Balance: ${{ number_format($balance ?? 0, 2) }}
                    </div>
                    <div class="dropdown">
                        <img src="{{ Auth::user()->avatar ? asset(Auth::user()->avatar) : 'https://via.placeholder.com/40' }}" 
                             class="rounded-circle profile-img" 
                             height="40" 
                             width="40" 
                             alt="Profile" 
                             id="profileDropdown" 
                             data-bs-toggle="dropdown">
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="{{ route('teacher.profile') }}">Profile</a></li>
                            <li>
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="dropdown-item">Logout</button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 py-4">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                    <div class="card-header bg-blue-500 text-white py-3">
                        <h5 class="mb-0" style="color: black;">
                            <i class="fas fa-chalkboard-teacher me-2" style="color: blue;"></i>Teacher Panel
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            @yield('sidebar-links')
                        </div>
                    </div>
                </div>

                <!-- Quick Stats -->
                <div class="card shadow-sm border-0 rounded-lg mt-4">
                    <div class="card-header bg-teal-500 text-white py-3">
                        <h5 class="mb-0" style="color: black;">
                            <i class="fas fa-chart-line me-2" style="color: blue;"></i>Quick Stats
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="d-flex justify-content-between mb-2">
                            <span>Total Courses:</span>
                            <strong>{{ $courses->count() }}</strong>
                        </div>
                        <div class="d-flex justify-content-between">
                            <span>Pending Withdrawals:</span>
                            <strong>${{ number_format($pendingWithdrawals ?? 0, 2) }}</strong>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="col-lg-9">
                @yield('content')
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    @stack('scripts')
</body>
</html>