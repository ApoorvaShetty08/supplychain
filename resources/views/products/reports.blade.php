<x-app-layout>
    <x-slot name="header">
        <h2>Reports & Analytics</h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="grid grid-cols-3 gap-4">
                <div class="p-4 bg-blue-100 rounded">
                    Total Products: {{ $totalProducts }}
                </div>
                <div class="p-4 bg-green-100 rounded">
                    Total Quantity: {{ $totalQuantity }}
                </div>
                <div class="p-4 bg-yellow-100 rounded">
                    Total Value: ${{ $totalValue }}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>