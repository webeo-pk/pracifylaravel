@extends('layouts.student')

@section('title', 'Dashboard')

@section('content')
<div class="space-y-6">
    <!-- Welcome Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold">Welcome back, {{ Auth::user()->name }}!</h1>
                <p class="mt-2 opacity-90">You've completed {{ $completedCourses }} courses this month</p>
            </div>
            <div class="flex items-center space-x-4">
                <div class="text-center">
                    {{-- <div class="text-3xl font-bold">{{ $dailyGoals }}%</div> --}}
                    <div class="text-sm">Daily Goal</div>
                </div>
                <button class="p-2 bg-white/10 rounded-full hover:bg-white/20">
                    <i class="fas fa-trophy text-xl"></i>
                </button>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
            <div class="flex items-center">
                <div class="p-3 bg-blue-100 rounded-lg mr-4">
                    <i class="fas fa-book-open text-blue-600 text-2xl"></i>
                </div>
                <div>
                    <p class="text-gray-500">Active Courses</p>
                    <h3 class="text-2xl font-bold">{{ $activeCourses }}</h3>
                </div>
            </div>
        </div>

        <!-- Progress Card -->
<div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
    <div class="flex items-center">
        <div class="p-3 bg-green-100 rounded-lg mr-4">
            <i class="fas fa-chart-line text-green-600 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500">Average Progress</p>
            <h3 class="text-2xl font-bold">{{ $averageProgress }}%</h3>
        </div>
    </div>
</div>

<!-- Certificates Card -->
<div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
    <div class="flex items-center">
        <div class="p-3 bg-purple-100 rounded-lg mr-4">
            <i class="fas fa-award text-purple-600 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500">Certificates Earned</p>
            {{-- <h3 class="text-2xl font-bold">{{ $certificatesCount }}</h3> --}}
        </div>
    </div>
</div>

<!-- Messages Card -->
<div class="bg-white p-6 rounded-xl shadow-sm hover:shadow-md transition">
    <div class="flex items-center">
        <div class="p-3 bg-pink-100 rounded-lg mr-4">
            <i class="fas fa-envelope text-pink-600 text-2xl"></i>
        </div>
        <div>
            <p class="text-gray-500">Unread Messages</p>
            {{-- <h3 class="text-2xl font-bold">{{ $unreadMessages }}</h3> --}}
        </div>
    </div>
</div>
    </div>

    <!-- Progress Chart -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Learning Progress</h2>
        <canvas id="progressChart" class="w-full h-64"></canvas>
    </div>

    <!-- Schedule & Upcoming Deadlines -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Today's Schedule</h2>
            <div id="calendar" class="h-96"></div>
        </div>

        <div class="bg-white rounded-xl shadow-md p-6">
            <h2 class="text-xl font-bold mb-4">Upcoming Deadlines</h2>
            <div class="space-y-4">
                @foreach($assignments as $assignment)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h3 class="font-medium">{{ $assignment->course->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $assignment->title }}</p>
                        <span class="text-xs text-gray-500">
                            Due: {{ $assignment->due_date->format('M d, Y h:i A') }}
                        </span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <span class="badge bg-{{ $assignment->status_color }} text-white">
                            {{ ucfirst($assignment->status) }}
                        </span>
                        <a href="{{ route('student.assignments.show', $assignment) }}"
                           class="btn btn-sm btn-primary">
                            View
                        </a>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>

    <!-- Recent Courses -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h2 class="text-xl font-bold mb-4">Continue Learning</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($recentCourses as $course)
            <div class="course-card bg-white rounded-lg shadow-sm hover:shadow-md transition">
                <img src="{{ $course->thumbnail }}" alt="{{ $course->name }}" class="w-full h-48 object-cover rounded-t-lg">
                <div class="p-4">
                    <h3 class="font-bold mb-2">{{ $course->name }}</h3>
                    <div class="flex items-center justify-between text-sm mb-2">
                        <span>Progress: {{ $course->progress }}%</span>
                        <span class="text-gray-500">{{ $course->time_remaining }}</span>
                    </div>
                    <div class="progress-bar bg-gray-200 rounded-full h-2">
                        <div class="bg-green-500 h-2 rounded-full" style="width: {{ $course->progress }}%"></div>
                    </div>
                    <div class="mt-4 flex justify-between">
                        <a href="{{ route('student.dashboard', $course) }}" class="btn btn-primary btn-sm">
                            Continue <i class="fas fa-arrow-right ml-2"></i>
                        </a>
                        <button class="btn btn-link text-gray-600">
                            <i class="fas fa-bookmark"></i>
                        </button>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</div>

{{-- @section('scripts')
<script>
    // Progress Chart
    const ctx = document.getElementById('progressChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($progressData['labels']),
            datasets: [{
                label: 'Progress',
                data: @json($progressData['values']),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.1)',
                tension: 0.4,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: { max: 100 }
            }
        }
    });

    // Calendar
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'timeGridDay',
            events: @json($calendarEvents),
            headerToolbar: { center: 'timeGridDay,timeGridWeek' }
        });
        calendar.render();
    });
</script>
@endsection --}}
@endsection
