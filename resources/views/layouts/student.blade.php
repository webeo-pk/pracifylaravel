<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title') - Student Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.css" rel="stylesheet">
    @stack('styles')
</head>
<body class="bg-gray-50 font-sans" x-data="{ darkMode: false }" :class="{ 'dark': darkMode }">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-to-r from-blue-600 to-blue-800 shadow-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('student.dashboard') }}">
                <img src="{{ asset('img/edu-logo.png') }}" height="30px" width="25px" alt="EduMaster" class="me-2">
                <span class="font-bold">Pracify</span>
            </a>

           <!-- Notification and Profile -->
            <div class="d-flex align-items-center">
                <div class="dropdown me-3">
                    <button class="btn btn-link text-white" type="button" id="notificationDropdown" data-bs-toggle="dropdown">
                        <i class="fas fa-bell"></i>
                        <span class="badge bg-danger rounded-pill">3</span>
                    </button>
                    <div class="dropdown-menu dropdown-menu-end p-2" style="min-width: 300px;">
                        <h6 class="dropdown-header">Notifications</h6>
                        <div class="notification-list">
                            <!-- Replace notifications loop with static content -->
                            <a href="#" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <i class="fas fa-file-alt text-blue-500"></i>
                                </div>
                                <div>
                                    <div class="small text-gray-500">2h ago</div>
                                    New assignment in Mathematics
                                </div>
                            </a>
                            <a href="#" class="dropdown-item d-flex align-items-center py-2">
                                <div class="me-3">
                                    <i class="fas fa-bullhorn text-purple-500"></i>
                                </div>
                                <div>
                                    <div class="small text-gray-500">5h ago</div>
                                    Course schedule updated
                                </div>
                            </a>
                            <div class="dropdown-item text-center small text-muted py-2">
                                No more notifications
                            </div>
                        </div>
                    </div>
                </div>

                <div class="dropdown">
                    <img src="{{ Auth::user()->avatar }}"
                         class="rounded-circle profile-img"
                         height="40"
                         width="40"
                         alt="Profile"
                         data-bs-toggle="dropdown">
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="{{ route('student.profile') }}">Profile</a></li>
                        <li><hr class="dropdown-divider"></li>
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
    </nav>

    <!-- Main Content -->
    <div class="container-fluid px-4 py-4">
        <div class="row g-4">
            <!-- Sidebar -->
            <div class="col-lg-3">
                <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                    <div class="card-header bg-blue-500 text-white py-3">
                        <h5 class="mb-0" style="color: black">
                            <i class="fas fa-user-graduate me-2" style="color: blue"></i>Student Panel
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('index') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-home me-2 text-blue-500"></i> Home
                            </a>
                            <a href="{{ route('student.mycourses') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-book me-2 text-green-500"></i> My Courses
                            </a>
                            <a href="#" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-calendar-alt me-2 text-purple-500"></i> Schedule
                            </a>
                            <a href="{{ route('student.assignments') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-tasks me-2 text-amber-500"></i> Assignments
                                <span class="badge bg-danger float-end">2</span>
                            </a>
                            <a href="{{ route('student.certificates') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-award me-2 text-teal-500"></i> Certificates
                            </a>
                            <a href="{{ route('student.discussions') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-comments me-2 text-pink-500"></i> Discussions
                            </a>
                            <a href="{{ route('student.settings') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-cog me-2 text-gray-500"></i> Settings
                            </a>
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
    <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.11.3/main.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('scripts')
</body>
</html>
