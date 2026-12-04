<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">My Room</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            @if($tenant && $tenant->room)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <h3 class="text-xl font-bold mb-4">Room {{ $tenant->room->room_number }}</h3>
                    
                    <div class="space-y-3">
                        <div class="flex justify-between border-b pb-2">
                            <span class="text-gray-500">Type</span>
                            <span class="font-medium">{{ $tenant->room->type }}</span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span class="text-gray-500">Capacity</span>
                            <span class="font-medium">{{ $tenant->room->capacity }} person(s)</span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span class="text-gray-500">Monthly Rent</span>
                            <span class="font-bold text-indigo-600">₱{{ number_format($tenant->room->monthly_rent, 2) }}</span>
                        </div>
                        <div class="flex justify-between border-b pb-2">
                            <span class="text-gray-500">Move-in Date</span>
                            <span class="font-medium">{{ $tenant->move_in_date }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-500">Emergency Contact</span>
                            <span class="font-medium">{{ $tenant->emergency_contact }}</span>
                        </div>
                    </div>
                </div>
            </div>
            @else
            <div class="bg-yellow-50 border border-yellow-200 p-6 rounded">
                <p class="text-yellow-700">No room assigned yet. Please contact the administrator.</p>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
