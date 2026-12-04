<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Rooms Management</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between mb-4">
                <h3 class="text-lg font-medium">All Rooms</h3>
                <a href="{{ route('admin.rooms.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">+ Add New Room</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">#</th>
                                <th>Room No.</th>
                                <th>Type</th>
                                <th>Capacity</th>
                                <th>Rent</th>
                                <th>Status</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($rooms as $room)
                            <tr class="border-b">
                                <td class="py-2">{{ $loop->iteration }}</td>
                                <td>{{ $room->room_number }}</td>
                                <td>{{ $room->type }}</td>
                                <td>{{ $room->capacity }}</td>
                                <td>₱{{ number_format($room->monthly_rent, 2) }}</td>
                                <td>
                                    <span class="px-2 py-1 text-xs rounded
                                        @if($room->status === 'available') bg-green-100 text-green-700
                                        @elseif($room->status === 'occupied') bg-blue-100 text-blue-700
                                        @else bg-yellow-100 text-yellow-700 @endif">
                                        {{ ucfirst($room->status) }}
                                    </span>
                                </td>
                                <td>
                                    <a href="{{ route('admin.rooms.edit', $room) }}" class="text-indigo-600 mr-2">Edit</a>
                                    <form action="{{ route('admin.rooms.destroy', $room) }}" method="POST" class="inline">
                                        @csrf @method('DELETE')
                                        <button class="text-red-600" onclick="return confirm('Delete this room?')">Delete</button>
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
</x-app-layout>
