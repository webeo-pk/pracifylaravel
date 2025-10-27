<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Users - Pracify Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-to-r from-indigo-600 to-indigo-800 shadow-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('img/edu-logo.png') }}" height="20px" width="25px" alt="EduMaster Admin" class="me-2">
                <span class="font-bold">Pracify Admin</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <li class="nav-item">
                        <a class="nav-link" href="{{ route('admin.dashboard') }}">
                            <i class="fas fa-tachometer-alt me-1"></i> Dashboard
                        </a>
                    </li>
                </ul>
                <div class="d-flex align-items-center">
                    <div class="text-white me-3">
                        <i class="fas fa-users-cog me-1"></i> User Management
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
                            <a href="{{ route('admin.users') }}" class="list-group-item list-group-item-action py-3 active">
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
            </div>

            <!-- Main Panel -->
            <div class="col-lg-9">
                <div class="card shadow-sm border-0 rounded-lg overflow-hidden">
                    <div class="card-header bg-gradient-to-r from-indigo-500 to-indigo-600 text-white py-3">
                        <h3 class="mb-0">
                            <i class="fas fa-users-cog me-2"></i>Manage Users
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        <div class="table-responsive">
                            <table class="table table-hover align-middle mb-0">
                                <thead class="bg-gray-100">
                                    <tr>
                                        <th class="px-4 py-3">User</th>
                                        <th class="px-4 py-3">Email</th>
                                        <th class="px-4 py-3">Role</th>
                                        <th class="px-4 py-3 text-end">Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($users as $user)
                                    <tr>
                                        <td class="px-4 py-3">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-indigo-100 rounded-circle p-2 me-3">
                                                    <i class="fas fa-user fa-lg text-indigo-600"></i>
                                                </div>
                                                <div>
                                                    <h6 class="mb-0 font-semibold">{{ $user->name }}</h6>
                                                    <small class="text-gray-600">Joined {{ $user->created_at->diffForHumans() }}</small>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="px-4 py-3">{{ $user->email }}</td>
                                        <td class="px-4 py-3">
                                            <span class="badge bg-{{ $user->role === 'admin' ? 'indigo' : 'blue' }}-100 text-{{ $user->role === 'admin' ? 'indigo' : 'blue' }}-800">
                                                {{ ucfirst($user->role) }}
                                            </span>
                                        </td>
                                        <td class="px-4 py-3 text-end">
                                            <form action="{{ route('admin.deleteUser', $user) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger btn-sm rounded-pill px-3 py-1">
                                                    <i class="fas fa-trash-alt me-1"></i>Delete
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
