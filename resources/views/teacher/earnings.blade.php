@extends('layouts.teacher')

@section('title', 'Earnings Report')

@section('sidebar-links')
    @include('partials.sidebar-links')
@endsection

@section('content')
<div class="space-y-6">
    <!-- Header Section -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Earnings Overview</h2>
                <p class="opacity-90">Your teaching financial summary</p>
            </div>
            <div class="bg-white/10 p-4 rounded-full">
                <i class="fas fa-coins text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <!-- Total Earnings -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-blue-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Earnings</p>
                    <p class="text-3xl font-bold text-blue-600">${{ number_format($totalEarnings, 2) }}</p>
                </div>
                <div class="bg-blue-100 p-3 rounded-full">
                    <i class="fas fa-wallet text-blue-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Courses -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-green-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Published Courses</p>
                    <p class="text-3xl font-bold text-green-600">{{ $courses->count() }}</p>
                </div>
                <div class="bg-green-100 p-3 rounded-full">
                    <i class="fas fa-book-open text-green-600 text-xl"></i>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-purple-100">
            <div class="flex items-center justify-between">
                <div>
                    <p class="text-gray-500 text-sm">Total Students</p>
                    <p class="text-3xl font-bold text-purple-600">{{ $courses->sum('enrollments_count') }}</p>
                </div>
                <div class="bg-purple-100 p-3 rounded-full">
                    <i class="fas fa-users text-purple-600 text-xl"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Main Content -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <!-- Earnings Chart -->
        <div class="bg-white p-6 rounded-xl shadow-md">
            <div class="flex items-center justify-between mb-6">
                <h3 class="text-lg font-semibold">Monthly Earnings</h3>
                <div class="text-sm text-gray-500">
                    <i class="fas fa-calendar-alt mr-2"></i>Last 12 Months
                </div>
            </div>
            <div class="h-80">
                <canvas id="earningsChart"></canvas>
            </div>
        </div>

        <!-- Course Performance -->
        <div class="bg-white p-6 rounded-xl shadow-md">
            <h3 class="text-lg font-semibold mb-6">Course Performance</h3>
            <div class="space-y-4">
                @forelse ($courses as $course)
                <div class="flex items-center justify-between p-4 bg-gray-50 rounded-lg">
                    <div>
                        <h4 class="font-medium text-gray-700">{{ $course->title }}</h4>
                        <p class="text-sm text-gray-500">{{ $course->enrollments_count }} enrollments</p>
                    </div>
                    <div class="text-right">
                        <p class="font-semibold text-blue-600">${{ number_format($course->earnings, 2) }}</p>
<p class="text-sm text-gray-500">
    @if($totalEarnings > 0)
        {{ number_format(($course->teacher_earnings / $totalEarnings) * 100, 1) }}%
    @else
        0%
    @endif
    of total
</p>
                    </div>
                </div>
                @empty
                <div class="text-center p-6 text-gray-500">
                    No courses found
                </div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Withdrawal Status -->
    <div class="bg-white p-6 rounded-xl shadow-md">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-lg font-semibold">Withdrawal History</h3>
            <a href="{{ route('teacher.withdrawals') }}" class="text-blue-600 hover:text-blue-800 text-sm">
                View All <i class="fas fa-arrow-right ml-1"></i>
            </a>
        </div>
        <div class="overflow-x-auto">
            <table class="w-full">
                <thead>
                    <tr class="text-left text-gray-500 border-b">
                        <th class="pb-3">Date</th>
                        <th class="pb-3">Amount</th>
                        <th class="pb-3">Status</th>
                        <th class="pb-3">Payment Method</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($recentWithdrawals as $withdrawal)
                    <tr class="border-b last:border-b-0">
                        <td class="py-4">{{ $withdrawal->created_at->format('M d, Y') }}</td>
                        <td class="py-4 font-medium">${{ number_format($withdrawal->amount, 2) }}</td>
                        <td class="py-4">
                            <span class="px-3 py-1 rounded-full text-sm
                                {{ $withdrawal->status === 'completed' ? 'bg-green-100 text-green-600' :
                                   ($withdrawal->status === 'pending' ? 'bg-yellow-100 text-yellow-600' :
                                   'bg-red-100 text-red-600') }}">
                                {{ ucfirst($withdrawal->status) }}
                            </span>
                        </td>
                        <td class="py-4 text-gray-500">{{ $withdrawal->payment_method }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="py-6 text-center text-gray-500">
                            No withdrawal history found
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

@section('scripts')
<script>
    // Earnings Chart
    const ctx = document.getElementById('earningsChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: @json($monthlyEarnings->pluck('month')),
            datasets: [{
                label: 'Earnings',
                data: @json($monthlyEarnings->pluck('total')),
                borderColor: '#3B82F6',
                backgroundColor: 'rgba(59, 130, 246, 0.05)',
                tension: 0.4,
                fill: true,
                pointBackgroundColor: '#3B82F6',
                pointBorderColor: '#fff',
                pointHoverRadius: 6
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: { display: false }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    grid: { color: '#f3f4f6' },
                    ticks: {
                        callback: function(value) {
                            return '$' + value
                        }
                    }
                },
                x: {
                    grid: { display: false }
                }
            },
            interaction: {
                mode: 'nearest',
                intersect: false
            }
        }
    });
</script>
@endsection
@endsection
