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

    <!-- Main Content -->
    <section class="max-w-7xl mx-auto px-5 md:px-8 py-10">

        <!-- Page Heading -->
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
    <div>
        <h2 class="text-2xl font-bold">Product Management</h2>

        <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
            Manage your store inventory, update product details, or remove products.
        </p>

        <a href="{{ route('shop') }}"
           class="inline-block mt-3 text-brand-orange font-semibold hover:underline">
            ← Back to Shop
        </a>
    </div>

    <a href="{{ route('products.create') }}"
       class="bg-brand-orange text-white px-5 py-3 rounded-lg font-semibold text-center hover:bg-orange-600 transition">
        + Add Product
    </a>
</div>

        <!-- Search and Category Filter -->
        <form action="{{ route('products.index') }}" method="GET"
              class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-4 mb-8 flex flex-col md:flex-row gap-3">

            <input
                type="text"
                name="search"
                value="{{ request('search') }}"
                placeholder="Search products..."
                class="flex-1 bg-transparent border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3 focus:outline-none focus:ring-2 focus:ring-brand-orange"
            >

            <select
                name="category"
                class="bg-white dark:bg-[#22272B] border border-gray-300 dark:border-gray-600 rounded-lg px-4 py-3"
            >
                <option value="">All Categories</option>

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ request('category') == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>

            <button type="submit"
                    class="bg-brand-dark dark:bg-brand-orange text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                Search
            </button>

            <a href="{{ route('products.index') }}"
               class="border border-gray-300 dark:border-gray-600 px-5 py-3 rounded-lg text-center hover:bg-gray-100 dark:hover:bg-gray-700">
                Reset
            </a>
        </form>

        <!-- Success Message -->
        @if (session('success'))
            <div class="bg-green-100 text-green-800 px-5 py-3 rounded-lg mb-6">
                {{ session('success') }}
            </div>
        @endif

        <!-- Product Grid -->
        @if ($products->count() > 0)

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4 md:gap-5">

                @foreach ($products as $product)

                    <article class="bg-white dark:bg-[#22272B] rounded-xl border border-gray-200 dark:border-gray-700 overflow-hidden hover:shadow-lg transition flex flex-col">

                        <!-- Product Image -->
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

                        <!-- Product Information -->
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

                            
<a href="{{ route('products.show', $product->id) }}"
   class="block text-center bg-brand-dark dark:bg-brand-orange text-white rounded-lg py-2.5 mt-4 text-sm font-semibold hover:bg-brand-orange transition">
    View Details
</a>

<a href="{{ route('products.edit', $product->id) }}"
   class="block text-center border border-gray-300 dark:border-gray-600 rounded-lg py-2.5 mt-2 text-sm font-semibold hover:bg-gray-100 dark:hover:bg-gray-700 transition">
    Edit Product
</a>

<form action="{{ route('products.destroy', $product->id) }}"
      method="POST"
      onsubmit="return confirm('Are you sure you want to delete this product?');">

    @csrf
    @method('DELETE')

    <button type="submit"
            class="w-full bg-red-600 text-white rounded-lg py-2.5 mt-2 text-sm font-semibold hover:bg-red-700 transition">
        Delete Product
    </button>
</form>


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
                    Try another search or category, or add your first product.
                </p>

                <a href="{{ route('products.create') }}"
                   class="inline-block bg-brand-orange text-white px-6 py-3 rounded-lg mt-5 hover:bg-orange-600">
                    Add a Product
                </a>
            </div>

        @endif

    </section>

@endsection