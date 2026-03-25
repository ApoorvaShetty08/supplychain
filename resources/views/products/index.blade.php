<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard - Products') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Flash Success Message -->
            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-2 rounded mb-4">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Summary Cards -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-6">
                <div class="p-4 bg-blue-100 rounded shadow">
                    <h3 class="font-semibold">Total Products</h3>
                    <p class="text-xl">{{ \App\Models\Product::count() }}</p>
                </div>
                <div class="p-4 bg-green-100 rounded shadow">
                    <h3 class="font-semibold">Total Quantity</h3>
                    <p class="text-xl">{{ \App\Models\Product::sum('quantity') }}</p>
                </div>
                <div class="p-4 bg-yellow-100 rounded shadow">
                    <h3 class="font-semibold">Total Value</h3>
                    <p class="text-xl">${{ \App\Models\Product::sum('price') }}</p>
                </div>
            </div>

            <!-- Add Product Button -->
            <div class="mb-4">
                <a href="{{ route('products.create') }}" class="inline-flex px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Add Product
                </a>
            </div>

            <!-- Search & Filter Form -->
            <form method="GET" class="mb-4 flex flex-wrap gap-2">
                <input type="text" name="search" placeholder="Search by name" value="{{ request('search') }}" class="border px-2 py-1 rounded">
                <input type="number" name="min_qty" placeholder="Min Qty" value="{{ request('min_qty') }}" class="border px-2 py-1 rounded">
                <input type="number" name="max_qty" placeholder="Max Qty" value="{{ request('max_qty') }}" class="border px-2 py-1 rounded">
                <button type="submit" class="bg-blue-500 text-white px-3 py-1 rounded hover:bg-blue-600">Search</button>
                <a href="{{ route('products.index') }}" class="bg-gray-300 text-black px-3 py-1 rounded hover:bg-gray-400">Reset</a>
            </form>

            <!-- Product Table -->
            <div class="overflow-x-auto">
                <table class="table-auto w-full border-collapse border border-gray-300">
                    <thead>
                        <tr class="bg-gray-200">
                            <th class="border px-4 py-2">Name</th>
                            <th class="border px-4 py-2">Quantity</th>
                            <th class="border px-4 py-2">Price</th>
                            <th class="border px-4 py-2">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($products as $product)
                            <tr>
                                <td class="border px-4 py-2">{{ $product->name }}</td>
                                <td class="border px-4 py-2">{{ $product->quantity }}</td>
                                <td class="border px-4 py-2">${{ $product->price }}</td>
                                <td class="border px-4 py-2">
                                    <a href="{{ route('products.edit', $product->id) }}" class="text-blue-500 mr-2">Edit</a>
                                    <form onsubmit="return confirm('Are you sure you want to delete this product?');" action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-500">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="border px-4 py-2 text-center">No products found</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            <div class="mt-4">
                {{ $products->links() }}
            </div>

        </div>
    </div>
</x-app-layout>