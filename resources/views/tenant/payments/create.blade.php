<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Record Payment</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-md mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg p-6">
                <form method="POST" action="{{ route('tenant.payments.store') }}">
                    @csrf
                    
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Month & Year</label>
                        <input type="month" name="month_year" class="w-full border-gray-300 rounded" required>
                    </div>
                    <div class="mb-4">
                        <label class="block font-medium mb-1">Remarks / Reference No.</label>
                        <textarea name="remarks" rows="3" class="w-full border-gray-300 rounded" placeholder="Optional: Enter payment reference or notes"></textarea>
                    </div>
                    
                    <div class="flex gap-4">
                        <a href="{{ route('tenant.payments.index') }}" class="px-4 py-2 border rounded">Cancel</a>
                        <button type="submit" class="bg-indigo-600 text-white px-4 py-2 rounded">Submit Payment</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</x-app-layout>
