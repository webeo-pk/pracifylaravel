@extends('layouts.teacher')

@section('title', 'Withdraw Funds')

@section('sidebar-links')
    @include('partials.sidebar-links')
@endsection

@section('content')
<div class="space-y-6">
    <!-- Balance Header -->
    <div class="bg-gradient-to-r from-blue-600 to-blue-800 text-white p-6 rounded-lg shadow-lg">
        <div class="flex items-center justify-between">
            <div>
                <h2 class="text-2xl font-bold">Available Balance</h2>
                <p class="text-4xl font-light mt-2">${{ number_format($balance, 2) }}</p>
            </div>
            <div class="bg-white/10 p-4 rounded-full">
                <i class="fas fa-wallet text-3xl"></i>
            </div>
        </div>
    </div>

    <!-- Withdrawal Form -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <h3 class="text-xl font-semibold mb-6">New Withdrawal Request</h3>
        
        @if(session('success'))
            <div class="bg-green-100 border-l-4 border-green-500 text-green-700 p-4 mb-6">
                {{ session('success') }}
            </div>
        @endif

        <form action="{{ route('teacher.requestWithdrawal') }}" method="POST">
            @csrf

            <!-- Amount Input -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Amount</label>
                <div class="relative">
                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">$</span>
                    <input type="number" name="amount" 
                           class="w-full pl-8 pr-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                           min="10" step="0.01" 
                           max="{{ $balance }}" 
                           value="{{ old('amount') }}"
                           placeholder="Enter amount"
                           required>
                </div>
                <p class="text-sm text-gray-500 mt-2">Minimum withdrawal: $10.00</p>
                @error('amount')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Account Details -->
            <div class="mb-6">
                <label class="block text-sm font-medium text-gray-700 mb-2">Payment Details</label>
                <textarea name="account_details" 
                          class="w-full px-4 py-3 border rounded-lg focus:ring-2 focus:ring-blue-500"
                          rows="4"
                          placeholder="Enter bank account or payment details"
                          required>{{ old('account_details') }}</textarea>
                @error('account_details')
                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Submit Button -->
            <button type="submit" 
                    class="w-full bg-blue-600 text-white py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300
                           {{ $balance < 10 ? 'opacity-50 cursor-not-allowed' : '' }}"
                    {{ $balance < 10 ? 'disabled' : '' }}>
                Request Withdrawal
            </button>
        </form>
    </div>

    <!-- Withdrawal History -->
    <div class="bg-white rounded-xl shadow-md p-6">
        <div class="flex items-center justify-between mb-6">
            <h3 class="text-xl font-semibold">Withdrawal History</h3>
        </div>

        @if($withdrawals->isEmpty())
            <div class="text-center p-6 text-gray-500">
                No withdrawal requests found
            </div>
        @else
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Date</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Amount</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Payment Details</th>
                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase">Status</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                        @foreach($withdrawals as $withdrawal)
                        <tr>
                            <td class="px-6 py-4 whitespace-nowrap">
                                {{ $withdrawal->created_at->format('M d, Y') }}
                            </td>
                            <td class="px-6 py-4 font-medium">
                                ${{ number_format($withdrawal->amount, 2) }}
                            </td>
                            <td class="px-6 py-4 text-gray-500">
                                {{ Str::limit($withdrawal->account_details, 40) }}
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-sm 
                                    {{ $withdrawal->status === 'completed' ? 'bg-green-100 text-green-600' : 
                                       ($withdrawal->status === 'pending' ? 'bg-yellow-100 text-yellow-600' : 
                                       'bg-red-100 text-red-600') }}">
                                    {{ ucfirst($withdrawal->status) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>
</div>

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const balance = {{ $balance }};
    const minWithdrawal = 10;
    
    if(balance < minWithdrawal) {
        document.querySelector('button[type="submit"]').setAttribute('disabled', true);
    }
});
</script>
@endsection
@endsection