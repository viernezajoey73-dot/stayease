<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Dashboard</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6 mb-6">
                <h3 class="text-lg font-semibold mb-2">Welcome back, {{ Auth::user()->name }}! 👋</h3>
                <p class="text-gray-600">Here's an overview of your stay with StayEase.</p>
            </div>

            @if($tenant)
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">My Room</h4>
                    <p class="text-2xl font-bold mt-1">{{ $tenant->room->room_number ?? '—' }}</p>
                    <p class="text-sm text-gray-500">{{ $tenant->room->type ?? '' }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Monthly Rent</h4>
                    <p class="text-2xl font-bold mt-1">₱{{ number_format($tenant->room->monthly_rent ?? 0, 2) }}</p>
                </div>
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                    <h4 class="text-gray-500 text-sm">Move-in Date</h4>
                    <p class="text-lg font-bold mt-1">{{ $tenant->move_in_date }}</p>
                </div>
            </div>
            @else
            <div class="bg-yellow-50 border border-yellow-200 p-4 rounded">
                <p class="text-yellow-700">You're not yet assigned to a room. Please check with the administrator.</p>
            </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <h4 class="font-semibold mb-3">Quick Links</h4>
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <a href="{{ route('tenant.room') }}" class="p-3 bg-indigo-50 rounded hover:bg-indigo-100">View My Room</a>
                    <a href="{{ route('tenant.payments.index') }}" class="p-3 bg-indigo-50 rounded hover:bg-indigo-100">Payment History</a>
                    <a href="{{ route('tenant.maintenance.create') }}" class="p-3 bg-indigo-50 rounded hover:bg-indigo-100">Report an Issue</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
