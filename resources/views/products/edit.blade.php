<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Product') }}
        </h2>
    </x-slot>

    <div class="py-6">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('products.update', $product->id) }}">
                @csrf
                @method('PUT')
                <div class="mb-4">
                    <input type="text" name="name" value="{{ $product->name }}" class="border p-2 w-full">
                </div>
                <div class="mb-4">
                    <input type="number" name="quantity" value="{{ $product->quantity }}" class="border p-2 w-full">
                </div>
                <div class="mb-4">
                    <input type="text" name="price" value="{{ $product->price }}" class="border p-2 w-full">
                </div>
                <button type="submit" class="px-4 py-2 bg-green-500 text-white rounded hover:bg-green-600">Update</button>
            </form>
        </div>
    </div>
</x-app-layout>