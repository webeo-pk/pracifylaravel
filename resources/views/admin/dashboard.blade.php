<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard - Pracify</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-to-r from-indigo-600 to-indigo-800 shadow-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('img/edu-logo.png') }}" height="25px"  width="25px"  alt="EduMaster Admin" class="me-2">
                <span class="font-bold">Pracify Admin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link active" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="text-white me-3">
                        <i class="fas fa-coins me-1"></i> Balance: ${{ number_format($adminEarnings, 2) }}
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
                    <div class="card-header bg-indigo-500 text-white py-3">
                        <h5 class="mb-0" style="color: black;">
                            <i class="fas fa-user-shield me-2" style="color: blue;"></i>Admin Panel
                        </h5>
                    </div>
                    <div class="card-body p-0">
                        <div class="list-group list-group-flush">
                            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-users-cog me-2 text-indigo-500"></i>
                                <span>Manage Users</span>
                                <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
                            </a>
                            <a href="{{ route('admin.courses') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-book-open me-2 text-blue-500"></i>
                                <span>Manage Courses</span>
                                <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
                            </a>
                            <a href="{{ route('admin.posts') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-file-alt me-2 text-green-500"></i>
                                <span>Manage Posts</span>
                                <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
                            </a>
                            <a href="{{ route('admin.withdrawals') }}" class="list-group-item list-group-item-action py-3">
                                <i class="fas fa-money-bill-wave me-2 text-amber-500"></i>
                                <span>Withdrawals</span>
                                <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
                            </a>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <button type="submit" class="list-group-item list-group-item-action py-3 text-start w-100 border-0">
                                    <i class="fas fa-sign-out-alt me-2 text-red-500"></i>
                                    <span>Log Out</span>
                                    <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="card shadow-sm border-0 rounded-lg mt-4">
                    <div class="card-header bg-teal-500 text-white py-3">
                        <h5 class="mb-0" style="color: black;">
                            <i class="fas fa-bolt me-2" style="color: blue;"></i>Quick Actions
                        </h5>
                    </div>
                    <div class="card-body">
                        <a href="{{ route('admin.courses') }}" class="btn btn-teal-100 w-100 mb-2">
                            <i class="fas fa-check-circle me-2"></i>Review Courses
                        </a>
                        <a href="{{ route('admin.users') }}" class="btn btn-indigo-100 w-100">
                            <i class="fas fa-user-edit me-2"></i>Manage Users
                        </a>
                    </div>
                </div>
            </div>

            <!-- Main Panel -->
            <div class="col-lg-9">
                <!-- Dashboard Header -->
                <div class="card shadow-sm border-0 rounded-lg overflow-hidden mb-4">
                    <div class="card-body bg-gradient-to-r from-indigo-500 to-indigo-600 p-5 text-white">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <h2 class="mb-2">Education Management</h2>
                                <p class="mb-0 opacity-75">
                                    Managing {{ $totalStudents }} students and {{ $totalCourses }} courses
                                </p>
                            </div>
                            <div class="col-md-4 text-md-end mt-3 mt-md-0">
                                <a href="{{ route('admin.courses') }}" class="btn btn-light btn-sm rounded-pill px-4">
                                    <i class="fas fa-plus me-1"></i> New Course
                                </a>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Key Metrics -->
                <div class="row g-4 mb-4">
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-indigo-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-user-graduate fa-xl text-indigo-600"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-indigo-800">{{ $totalStudents }}</h3>
                                <p class="text-sm text-gray-600">Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-blue-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-chalkboard-teacher fa-xl text-blue-600"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-blue-800">{{ $totalTeachers }}</h3>
                                <p class="text-sm text-gray-600">Instructors</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-green-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-book-open fa-xl text-green-600"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-green-800">{{ $totalCourses }}</h3>
                                <p class="text-sm text-gray-600">Courses</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-3">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-amber-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-hand-holding-usd fa-xl text-amber-600"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-amber-800">${{ number_format($totalRevenue, 2) }}</h3>
                                <p class="text-sm text-gray-600">Total Revenue</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Course Management Section -->
                <div class="row g-4 mb-4">
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-purple-500 text-white py-3">
                                <h5 class="mb-0" style="color: black;">
                                    <i class="fas fa-tasks me-2" style="color: blue;"></i>Course Approvals
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    @foreach($pendingCourses as $course)
                                    <div class="list-group-item border-0 py-3">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <h6 class="mb-1">{{ $course->title }}</h6>
                                                <small class="text-gray-600">By {{ $course->teacher->name }}</small>
                                            </div>
                                            <div class="btn-group">
                                                <form action="{{ route('admin.approveCourse', $course) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-success">
                                                        <i class="fas fa-check"></i>
                                                    </button>
                                                </form>
                                                <form action="{{ route('admin.rejectCourse', $course) }}" method="POST">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-danger ms-2">
                                                        <i class="fas fa-times"></i>
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Financial Overview -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-green-500 text-white py-3">
                                <h5 class="mb-0" style="color: black;">
                                    <i class="fas fa-chart-pie me-2"style="color: blue;"></i >Revenue Split
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="row text-center">
                                    <div class="col-md-6 mb-4">
                                        <div class="bg-indigo-100 p-4 rounded-lg">
                                            <h3 class="text-2xl font-bold text-indigo-800">30%</h3>
                                            <p class="text-sm text-gray-600">Platform Commission</p>
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="bg-blue-100 p-4 rounded-lg">
                                            <h3 class="text-2xl font-bold text-blue-800">70%</h3>
                                            <p class="text-sm text-gray-600">Teacher Earnings</p>
                                        </div>
                                    </div>
                                </div>
                                <p class="text-sm text-gray-600">
                                    * Based on {{ $totalEnrollments }} course enrollments
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
