@extends('layouts.app')

@section('title', $product->name . ' | Shutter Supply')

@section('content')

<section class="max-w-7xl mx-auto px-5 md:px-8 py-10">

    <!-- Breadcrumb -->
    <div class="text-sm text-gray-500 dark:text-gray-400 mb-8">
        <a href="{{ route('products.index') }}" class="hover:text-brand-orange">
            Home
        </a>
        <span class="mx-2">/</span>
        <span class="text-brand-dark dark:text-white">Product Details</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-14">

        <!-- Product Image -->
        <div class="bg-white dark:bg-[#22272B] rounded-2xl border border-gray-200 dark:border-gray-700 p-5 flex items-center justify-center min-h-[350px] md:min-h-[500px]">

            @if ($product->image)
                <img
                    src="{{ asset('storage/' . $product->image) }}"
                    alt="{{ $product->name }}"
                    class="w-full h-[350px] md:h-[450px] object-contain"
                >
            @else
                <div class="text-gray-400">
                    No Image Available
                </div>
            @endif

        </div>

        <!-- Product Information -->
        <div class="py-3 md:py-8">

            <p class="text-sm uppercase tracking-widest text-brand-orange font-semibold">
                {{ $product->category->name ?? 'Uncategorized' }}
            </p>

            <h1 class="text-3xl md:text-4xl font-bold mt-4 leading-tight">
                {{ $product->name }}
            </h1>

            <p class="text-3xl font-bold mt-6 text-brand-orange">
                ₱{{ number_format((float) $product->price, 2) }}
            </p>

            <div class="mt-6">
                <span class="bg-green-100 text-green-700 px-4 py-2 rounded-full text-sm font-medium">
                    In Stock
                </span>
            </div>

            <div class="border-t border-gray-200 dark:border-gray-700 mt-8 pt-6">

                <h2 class="font-bold text-lg">
                    Product Description
                </h2>

                <p class="text-gray-600 dark:text-gray-400 leading-relaxed mt-3">
                    {{ $product->description ?: 'No product description available.' }}
                </p>

            </div>

            <!-- Product Actions -->
            <div class="flex flex-col sm:flex-row gap-3 mt-10">

                <button
                    type="button"
                    class="flex-1 bg-brand-orange text-white px-6 py-3 rounded-lg font-semibold hover:bg-orange-600 transition">
                    Add to Cart
                </button>

                <a href="{{ route('products.index') }}"
                   class="flex-1 text-center border border-gray-300 dark:border-gray-600 px-6 py-3 rounded-lg hover:bg-gray-100 dark:hover:bg-gray-700 transition">
                    Back to Store
                </a>

            </div>

            <!-- Management Actions -->
            <div class="border-t border-gray-200 dark:border-gray-700 mt-10 pt-6">

                <p class="text-xs uppercase tracking-widest text-gray-400 mb-4">
                    Product Management
                </p>

                <div class="flex flex-wrap items-center gap-5">

                    <a href="{{ route('products.edit', $product->id) }}"
                       class="text-sm font-semibold text-brand-orange hover:underline">
                        Edit Product
                    </a>

                    <form action="{{ route('products.destroy', $product->id) }}"
                          method="POST"
                          onsubmit="return confirm('Are you sure you want to delete this product?')">

                        @csrf
                        @method('DELETE')

                        <button type="submit"
                                class="text-sm font-semibold text-red-500 hover:underline">
                            Delete Product
                        </button>

                    </form>

                </div>

            </div>

        </div>

    </div>

</section>

@endsection