@extends('layouts.teacher')

@section('title', 'Dashboard')

@section('sidebar-links')
    <a href="{{ route('teacher.create_course') }}" class="list-group-item list-group-item-action py-3">
        <i class="fas fa-plus-circle me-2 text-blue-500"></i>
        <span>Create Course</span>
        <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
    </a>
    <a href="{{ route('teacher.my_courses') }}" class="list-group-item list-group-item-action py-3">
        <i class="fas fa-book me-2 text-green-500"></i>
        <span>My Courses</span>
        <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
    </a>
    <a href="{{ route('teacher.earnings') }}" class="list-group-item list-group-item-action py-3">
        <i class="fas fa-coins me-2 text-amber-500"></i>
        <span>Earnings</span>
        <i class="fas fa-chevron-right float-end text-gray-400 mt-1"></i>
    </a>
    <a href="{{ route('teacher.withdrawals') }}" class="list-group-item list-group-item-action py-3">
        <i class="fas fa-wallet me-2 text-purple-500"></i>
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
@endsection

@section('content')
    <!-- Dashboard Header -->
    <div class="card shadow-sm border-0 rounded-lg overflow-hidden mb-4">
        <div class="card-body bg-gradient-to-r from-blue-500 to-blue-600 p-5 text-white">
            <div class="row align-items-center">
                <div class="col-md-8">
                    <h2 class="mb-2">Welcome, {{ Auth::user()->first_name }}!</h2>
                    <p class="mb-0 opacity-75">
                        Teaching {{ $courses->sum('enrollments_count') }} students across {{ $courses->count() }} courses
                    </p>
                </div>
                <div class="col-md-4 text-md-end mt-3 mt-md-0">
                    <a href="{{ route('teacher.create_course') }}" class="btn btn-light btn-sm rounded-pill px-4">
                        <i class="fas fa-plus me-1"></i> New Course
                    </a>
                </div>
            </div>
        </div>
    </div>

      <div class="row g-4 mb-4">
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-blue-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-wallet fa-xl text-blue-600"></i>
                                </div>
<h3 class="text-2xl font-bold text-blue-800">${{ number_format($totalEarnings ?? 0, 2) }}</h3>                                <p class="text-sm text-gray-600">Total Earnings</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-green-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-users fa-xl text-green-600"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-green-800">{{ $courses->sum('enrollments_count') }}</h3>
                                <p class="text-sm text-gray-600">Total Students</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="card shadow-sm border-0 text-center py-4">
                            <div class="card-body">
                                <div class="bg-amber-100 rounded-circle w-16 h-16 flex items-center justify-center mx-auto mb-3">
                                    <i class="fas fa-file-signature fa-xl text-amber-600"></i>
                                </div>
                                <h3 class="text-2xl font-bold text-amber-800">{{ $courses->count() }}</h3>
                                <p class="text-sm text-gray-600" >Published Courses</p>
                            </div>
                        </div>
                    </div>
                </div>


<div class="row g-4">
                    <!-- Courses Overview -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-purple-500 text-white py-3">
                                <h5 class="mb-0" style="color: black;">
                                    <i class="fas fa-book-open me-2" style="color: blue;"></i>Recent Courses
                                </h5>
                            </div>
                            <div class="card-body">
                                <div class="list-group">
                                    @foreach($courses->take(5) as $course)
                                    <div class="list-group-item border-0 py-3 d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">{{ $course->title }}</h6>
                                            <small class="text-muted">{{ $course->enrollments_count }} students</small>
                                        </div>
                                        <span class="badge bg-primary rounded-pill">${{ $course->price }}</span>
                                    </div>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Earnings Chart -->
                    <div class="col-md-6">
                        <div class="card shadow-sm border-0 h-100">
                            <div class="card-header bg-green-500 text-white py-3">
                                <h5 class="mb-0" style="color: black;">
                                    <i class="fas fa-chart-line me-2" style="color: blue;"></i>Earnings Overview
                                </h5>
                            </div>
                            <div class="card-body">
                                <canvas id="earningsChart" style="height: 250px;"></canvas>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        // Earnings Chart Script
        const ctx = document.getElementById('earningsChart').getContext('2d');
        const monthlyEarnings = @json($monthlyEarnings ?? []);

        new Chart(ctx, {
            type: 'line',
            data: {
                labels: monthlyEarnings.map(item => item.month),
                datasets: [{
                    label: 'Monthly Earnings',
                    data: monthlyEarnings.map(item => item.total),
                    borderColor: '#3B82F6',
                    tension: 0.4,
                    fill: true,
                    backgroundColor: '#BFDBFE'
                }]
            },
            options: {
                responsive: true,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        ticks: {
                            callback: function(value) {
                                return '$' + value;
                            }
                        }
                    }
                }
            }
        });

    </script>
@endsection
