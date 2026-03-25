<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Add Product') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <!-- Display Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-800 p-3 rounded mb-4">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('products.store') }}">
                @csrf
                <div class="mb-4">
                    <label class="block mb-1 font-medium">Product Name</label>
                    <input type="text" name="name" value="{{ old('name') }}" placeholder="Name" class="border p-2 w-full rounded">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Quantity</label>
                    <input type="number" name="quantity" value="{{ old('quantity') }}" placeholder="Quantity" class="border p-2 w-full rounded">
                </div>

                <div class="mb-4">
                    <label class="block mb-1 font-medium">Price</label>
                    <input type="text" name="price" value="{{ old('price') }}" placeholder="Price" class="border p-2 w-full rounded">
                </div>

                <button type="submit" class="px-4 py-2 bg-blue-500 text-white rounded hover:bg-blue-600">
                    Save Product
                </button>
                <a href="{{ route('products.index') }}" class="ml-2 px-4 py-2 bg-gray-300 text-black rounded hover:bg-gray-400">
                    Cancel
                </a>
            </form>
        </div>
    </div>
</x-app-layout>