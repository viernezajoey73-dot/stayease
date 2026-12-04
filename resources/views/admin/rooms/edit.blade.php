<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Edit Room: {{ $room->room_number }}</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <form method="POST" action="{{ route('admin.rooms.update', $room) }}">
                        @csrf @method('PUT')
                        
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Room Number</label>
                            <input type="text" name="room_number" value="{{ $room->room_number }}" class="w-full border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Type</label>
                            <input type="text" name="type" value="{{ $room->type }}" class="w-full border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Capacity</label>
                            <input type="number" name="capacity" value="{{ $room->capacity }}" class="w-full border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Monthly Rent (₱)</label>
                            <input type="number" step="0.01" name="monthly_rent" value="{{ $room->monthly_rent }}" class="w-full border-gray-300 rounded" required>
                        </div>
                        <div class="mb-4">
                            <label class="block font-medium mb-1">Status</label>
                            <select name="status" class="w-full border-gray-300 rounded">
                                <option value="available" @selected($room->status === 'available')>Available</option>
                                <option value="occupied" @selected($room->status === 'occupied')>Occupied</option>
                                <option value="maintenance" @selected($room->status === 'maintenance')>Maintenance</option>
                            </select>
                        </div>
                        
                        <div class="flex gap-4">
                            <a href="{{ route('admin.rooms.index') }}" class="px-4 py-2 border rounded">Cancel</a>
                            <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Update Room</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
