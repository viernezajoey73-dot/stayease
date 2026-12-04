<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Maintenance Requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($requests->count() > 0)
                    @foreach($requests as $req)
                    <div class="border-b pb-4 mb-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold">{{ $req->subject }}</h4>
                                <p class="text-sm text-gray-500">
                                    {{ $req->tenant->user->name ?? 'Unknown Tenant' }} — Room {{ $req->tenant->room->room_number ?? '—' }}
                                    · {{ $req->created_at->format('F j, Y') }}
                                </p>
                                <p class="mt-2">{{ $req->description }}</p>
                            </div>
                            <span class="px-2 py-1 text-xs rounded
                                @if($req->status === 'pending') bg-yellow-100 text-yellow-700
                                @elseif($req->status === 'in-progress') bg-blue-100 text-blue-700
                                @else bg-green-100 text-green-700 @endif">
                                {{ ucfirst($req->status) }}
                            </span>
                        </div>
                    </div>
                    @endforeach
                    @else
                    <p class="text-gray-500">No maintenance requests yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
