<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Withdrawal Requests - EduMaster Admin</title>
    <link href="https://cdn.jsdelivr.net/npm/tailwindcss@2.2.19/dist/tailwind.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-gray-50 font-sans">
    <!-- Navigation -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-gradient-to-r from-indigo-600 to-indigo-800 shadow-lg">
        <div class="container-fluid px-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('img/edu-logo.png') }}" height="30px" width="25px" alt="EduMaster Admin" class="me-2">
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
                        <i class="fas fa-wallet me-1"></i> Total Payouts: ${{ number_format($totalPayouts, 2) }}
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
                        <h5 class="mb-0"style="color: black;">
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
                            <a href="{{ route('admin.withdrawals') }}" class="list-group-item list-group-item-action py-3 active">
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
                            <i class="fas fa-money-check-alt me-2"></i>Withdrawal Requests
                        </h3>
                    </div>
                    <div class="card-body p-0">
                        @if($withdrawals->isEmpty())
                            <div class="text-center p-5">
                                <i class="fas fa-piggy-bank fa-3x text-gray-300 mb-3"></i>
                                <h5 class="text-gray-500">No withdrawal requests found</h5>
                            </div>
                        @else
                            <div class="table-responsive">
                                <table class="table table-hover align-middle mb-0">
                                    <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-3">Teacher</th>
                                            <th class="px-4 py-3">Amount</th>
                                            <th class="px-4 py-3">Bank Details</th>
                                            <th class="px-4 py-3">Status</th>
                                            <th class="px-4 py-3 text-end">Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($withdrawals as $withdrawal)
                                        <tr>
                                            <td class="px-4 py-3">
                                                @if($withdrawal->teacher)
                                                <div class="d-flex align-items-center">
                                                    <div class="bg-blue-100 rounded-circle p-2 me-3">
                                                        <i class="fas fa-chalkboard-teacher fa-lg text-blue-600"></i>
                                                    </div>
                                                    <div>
                                                        <h6 class="mb-0 font-semibold">{{ $withdrawal->teacher->name }}</h6>
                                                        <small class="text-gray-600">{{ $withdrawal->teacher->email }}</small>
                                                    </div>
                                                </div>
                                                @else
                                                <div class="text-danger">
                                                    <i class="fas fa-exclamation-triangle me-2"></i>Teacher not found
                                                </div>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="badge bg-green-100 text-green-800">
                                                    ${{ number_format($withdrawal->amount, 2) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <div class="text-sm text-gray-600">
                                                    {{ $withdrawal->account_details }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3">
                                                <span class="badge rounded-pill
                                                    @if($withdrawal->status === 'pending') bg-amber-100 text-amber-800
                                                    @elseif($withdrawal->status === 'approved') bg-green-100 text-green-800
                                                    @else bg-red-100 text-red-800 @endif">
                                                    <i class="fas
                                                        @if($withdrawal->status === 'pending') fa-clock
                                                        @elseif($withdrawal->status === 'approved') fa-check-circle
                                                        @else fa-times-circle @endif
                                                        me-1"></i>
                                                    {{ ucfirst($withdrawal->status) }}
                                                </span>
                                            </td>
                                            <td class="px-4 py-3 text-end">
                                                <form action="{{ route('admin.updateWithdrawal', $withdrawal) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('PUT')
                                                    <div class="input-group" style="min-width: 200px;">
                                                        <select name="status" class="form-select form-select-sm border-gray-300 rounded-start-pill">
                                                            <option value="pending" {{ $withdrawal->status === 'pending' ? 'selected' : '' }}>Pending</option>
                                                            <option value="approved" {{ $withdrawal->status === 'approved' ? 'selected' : '' }}>Approved</option>
                                                            <option value="rejected" {{ $withdrawal->status === 'rejected' ? 'selected' : '' }}>Rejected</option>
                                                        </select>
                                                        <button type="submit" class="btn btn-indigo-500 btn-sm rounded-end-pill px-3">
                                                            <i class="fas fa-sync-alt me-1"></i>Update
                                                        </button>
                                                    </div>
                                                </form>
                                            </td>
                                        </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
