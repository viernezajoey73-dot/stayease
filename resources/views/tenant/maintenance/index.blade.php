<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Maintenance Requests</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-2xl mx-auto sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-medium">My Requests</h3>
                <a href="{{ route('tenant.maintenance.create') }}" class="bg-indigo-600 text-white px-4 py-2 rounded">+ New Request</a>
            </div>

            @if(session('success'))
                <div class="bg-green-100 text-green-700 p-3 rounded mb-4">{{ session('success') }}</div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    @if($requests->count() > 0)
                    @foreach($requests as $req)
                    <div class="border-b pb-4 mb-4">
                        <div class="flex justify-between items-start">
                            <div>
                                <h4 class="font-semibold">{{ $req->subject }}</h4>
                                <p class="text-sm text-gray-500">{{ $req->created_at->format('F j, Y g:i A') }}</p>
                                <p class="mt-1 text-gray-600">{{ Str::limit($req->description, 80) }}</p>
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
