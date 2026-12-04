<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Payments</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium">Payment History</h3>
                <a href="{{ route('tenant.payments.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">+ Record Payment</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($payments->count() > 0)
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">#</th>
                                <th>Month</th>
                                <th>Amount</th>
                                <th>Date Paid</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($payments as $payment)
                            <tr class="border-b">
                                <td class="py-2">{{ $loop->iteration }}</td>
                                <td>{{ $payment->month_year }}</td>
                                <td>₱{{ number_format($payment->amount, 2) }}</td>
                                <td>{{ $payment->payment_date ?? '—' }}</td>
                                <td>
                                    <span class="px-2 py-1 text-xs rounded
                                        @if($payment->status === 'paid') bg-green-100 text-green-700
                                        @else bg-red-100 text-red-700 @endif">
                                        {{ ucfirst($payment->status) }}
                                    </span>
                                </td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <p class="text-gray-500">No payment records yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
