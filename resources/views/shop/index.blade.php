@extends('layouts.app')

@section('title', 'Shop | Shutter Supply')

@section('content')

    <!-- Hero Section -->
    <section class="bg-brand-dark text-white">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-16 md:py-20">
            <p class="text-brand-orange uppercase tracking-widest text-sm font-semibold mb-3">
                Your photography essentials
            </p>

            <h1 class="text-4xl md:text-5xl font-bold max-w-2xl leading-tight">
                Find the right gear for every shot.
            </h1>

            <p class="text-gray-300 mt-4 max-w-xl">
                Explore cameras, lenses, lighting equipment, and accessories
                made for your next creative project.
            </p>
        </div>
    </section>

    <!-- Product Catalog -->
    <section class="max-w-7xl mx-auto px-5 md:px-8 py-10">

        <div class="flex flex-col md:flex-row md:justify-between md:items-center gap-3 mb-7">
            <div>
                <h2 class="text-2xl font-bold">Our Products</h2>
                <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                    Browse our photography and camera equipment.
                </p>
            </div>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                {{ $products->total() }} products available
            </p>
        </div>

        <!-- Search -->
        <form action="{{ route('shop') }}" method="GET"
              class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-4 mb-8 flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search products..."
                class="flex-1 bg-transparent border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-orange"
            >

            <button type="submit"
                    class="bg-brand-dark dark:bg-brand-orange text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                Search
            </button>

            <a href="{{ route('shop') }}"
               class="border border-gray-300 dark:border-gray-600 px-5 py-3 rounded-lg text-center hover:bg-gray-100 dark:hover:bg-gray-700">
                Reset
            </a>
        </form>

        <!-- Product Grid -->
        @if ($products->count() > 0)

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">

                @foreach ($products as $product)

                    <article class="bg-white dark:bg-[#22272B] rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition flex flex-col">

                        <a href="{{ route('products.show', $product->id) }}"
                           class="h-40 sm:h-44 md:h-48 bg-gray-50 dark:bg-[#2C3237] flex items-center justify-center p-3">

                            @if ($product->image)
                                <img
                                    src="{{ asset('storage/' . $product->image) }}"
                                    alt="{{ $product->name }}"
                                    class="w-full h-full object-contain"
                                >
                            @else
                                <span class="text-gray-400 text-sm">
                                    No Image Available
                                </span>
                            @endif
                        </a>

                        <div class="p-3 md:p-4 flex flex-col flex-1">

                            <p class="text-[10px] md:text-xs uppercase tracking-wide text-brand-orange font-semibold">
                                {{ $product->category->name ?? 'Uncategorized' }}
                            </p>

                            <h3 class="text-sm md:text-base font-bold mt-2 line-clamp-2 min-h-10">
                                {{ $product->name }}
                            </h3>

                            <p class="text-gray-500 dark:text-gray-400 text-xs mt-2 line-clamp-2 min-h-8">
                                {{ $product->description ?? 'No description available.' }}
                            </p>

                            <div class="flex flex-wrap justify-between items-center gap-2 mt-auto pt-4">
                                <p class="text-base md:text-lg font-bold">
                                    ₱{{ number_format($product->price, 2) }}
                                </p>

                                @if ($product->stock > 0)
                                <span class="text-[10px] bg-green-100 text-green-700 px-2 py-1 rounded-full font-semibold">
                                    In Stock ({{ $product->stock }})
                                </span>
                                @else
                                <span class="text-[10px] bg-red-100 text-red-700 px-2 py-1 rounded-full font-semibold">
                                    Out of Stock
                                </span>
                                @endif
                            </div>

                            @if ($product->stock > 0)
    <form action="{{ route('cart.add', $product->id) }}" method="POST" class="mt-4">
        @csrf

        <input type="hidden" name="quantity" value="1">

        <button type="submit"
                class="w-full bg-brand-orange text-white py-2 rounded-lg font-semibold hover:opacity-90 transition">
            Add to Cart
        </button>
    </form>
@else
    <button type="button"
            disabled
            class="w-full bg-gray-300 text-gray-500 py-2 rounded-lg font-semibold cursor-not-allowed mt-4">
        Out of Stock
    </button>
@endif

                            <a href="{{ route('products.show', $product->id) }}"
                               class="block text-center bg-brand-dark dark:bg-brand-orange text-white rounded-lg py-2.5 mt-4 text-sm font-semibold hover:bg-brand-orange transition">
                                View Details
                            </a>

                        </div>
                    </article>

                @endforeach

            </div>

            <!-- Pagination -->
            <div class="mt-10">
                {{ $products->links() }}
            </div>

        @else

            <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-12 text-center">
                <h3 class="text-xl font-bold">No products found</h3>

                <p class="text-gray-500 dark:text-gray-400 mt-2">
                    Try another search.
                </p>
            </div>

        @endif

    </section>

@endsection