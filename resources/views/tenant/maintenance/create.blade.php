<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Submit Maintenance Request</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tenant.maintenance.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Subject</label>
                        <input type="text" name="subject" class="w-full border-gray-300 rounded" placeholder="e.g., Broken light bulb" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Description</label>
                        <textarea name="description" rows="5" class="w-full border-gray-300 rounded" placeholder="Describe the issue in detail..." required></textarea>
                    </div>
                    
                    <div class="flex gap-4">
                        <a href="{{ route('tenant.maintenance.index') }}" class="px-4 py-2 border rounded">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Submit Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
