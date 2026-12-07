@extends('layouts.app')

@section('title', $product->name . ' | Shutter Supply')

@section('content')

<section class="max-w-7xl mx-auto px-5 md:px-8 py-12">

    <!-- Back to Shop -->
    <a href="{{ route('shop') }}"
       class="inline-flex items-center text-sm text-gray-500 dark:text-gray-400 hover:text-brand-orange mb-8">
        ← Back to Shop
    </a>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-10 lg:gap-16">

        <!-- Product Image -->
        <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-2xl p-6 flex items-center justify-center min-h-[350px]">

            @if ($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-full max-h-[450px] object-contain"
                >
            @else
                <span class="text-gray-400">No Image Available</span>
            @endif

        </div>

        <!-- Product Information -->
        <div class="flex flex-col justify-center">

            <p class="text-brand-orange uppercase tracking-widest text-sm font-semibold">
                {{ $product->category->name ?? 'Uncategorized' }}
            </p>

            <h1 class="text-3xl md:text-4xl font-bold mt-3">
                {{ $product->name }}
            </h1>

            <p class="text-2xl md:text-3xl font-bold mt-6">
                ₱{{ number_format($product->price, 2) }}
            </p>

            <div class="mt-5">
                @if ($product->stock > 0)
                    <span class="inline-block bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-semibold">
                        In Stock
                    </span>
                @else
                    <span class="inline-block bg-red-100 text-red-700 px-4 py-2 rounded-full text-sm font-semibold">
                        Out of Stock
                    </span>
                @endif
            </div>

            <!-- Description -->
            <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6">
                <h2 class="text-lg font-bold mb-3">
                    Product Description
                </h2>

                <p class="text-gray-600 dark:text-gray-300 leading-relaxed whitespace-pre-line">
                    {{ $product->description ?? 'No description available for this product.' }}
                </p>
            </div>

            <!-- Product Details -->
            <div class="mt-8 border-t border-gray-200 dark:border-gray-700 pt-6 space-y-3">

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Category</span>
                    <span class="font-semibold">
                        {{ $product->category->name ?? 'Uncategorized' }}
                    </span>
                </div>

                <div class="flex justify-between text-sm">
                    <span class="text-gray-500 dark:text-gray-400">Available Stock</span>
                    <span class="font-semibold">
                        {{ $product->stock }} units
                    </span>
                </div>


@if ($product->stock > 0)
    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-6">
        @csrf

        <label for="quantity" class="block text-sm font-semibold mb-2 text-gray-700 dark:text-gray-300">
            Quantity
        </label>

        <input
            type="number"
            name="quantity"
            id="quantity"
            value="1"
            min="1"
            max="{{ $product->stock }}"
            required
            class="w-24 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2 mb-4"
        >

        <button type="submit"
                class="block w-full bg-brand-orange text-white py-3 rounded-lg font-semibold hover:opacity-90 transition">
            Add to Cart
        </button>
    </form>
@else
    <button type="button"
            disabled
            class="w-full bg-gray-300 text-gray-500 py-3 rounded-lg font-semibold cursor-not-allowed mt-6">
        Out of Stock
    </button>
@endif


            </div>

            <a href="{{ route('shop') }}"
               class="block text-center bg-brand-dark dark:bg-brand-orange text-white rounded-lg py-3 mt-8 font-semibold hover:opacity-90 transition">
                Continue Shopping
            </a>

        </div>

    </div>

</section>

@endsection