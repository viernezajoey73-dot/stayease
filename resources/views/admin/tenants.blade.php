<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Tenant List</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($tenants->count() > 0)
                    <table class="w-full text-left">
                        <thead>
                            <tr class="border-b">
                                <th class="py-2">#</th>
                                <th>Name</th>
                                <th>Room</th>
                                <th>Move-in Date</th>
                                <th>Emergency Contact</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($tenants as $tenant)
                            <tr class="border-b">
                                <td class="py-2">{{ $loop->iteration }}</td>
                                <td>{{ $tenant->user->name ?? '—' }}</td>
                                <td>{{ $tenant->room->room_number ?? '—' }} ({{ $tenant->room->type ?? '' }})</td>
                                <td>{{ $tenant->move_in_date }}</td>
                                <td>{{ $tenant->emergency_contact }}</td>
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                    @else
                    <p class="text-gray-500">No tenants registered yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
