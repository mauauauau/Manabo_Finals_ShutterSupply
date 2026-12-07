@extends('layouts.app')

@section('title', 'Categories | Shutter Supply')

@section('content')

    <!-- Hero Section -->
    <section class="bg-brand-dark text-white">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-16 md:py-20">
            <p class="text-brand-orange uppercase tracking-widest text-sm font-semibold mb-3">
                Explore our collection
            </p>

            <h1 class="text-4xl md:text-5xl font-bold max-w-2xl leading-tight">
                Find the right gear for your creativity.
            </h1>

            <p class="text-gray-300 mt-4 max-w-xl">
                Browse our photography equipment by category and discover
                the tools you need for every shot.
            </p>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="max-w-7xl mx-auto px-5 md:px-8 py-12">

        <div class="mb-8">
            <h2 class="text-2xl font-bold">All Categories</h2>
            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                Explore our available photography equipment categories.
            </p>
        </div>

        @if ($categories->count() > 0)

            <div class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-4 gap-5">

                @foreach ($categories as $category)

                    <a href="{{ route('shop', ['category' => $category->id]) }}"
                       class="group bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-6 hover:border-brand-orange hover:shadow-lg transition">

                        <div class="w-12 h-12 rounded-lg bg-orange-100 dark:bg-[#3A302B] flex items-center justify-center mb-5">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                 class="w-6 h-6 text-brand-orange"
                                 fill="none"
                                 viewBox="0 0 24 24"
                                 stroke="currentColor"
                                 stroke-width="1.8">
                                <path stroke-linecap="round"
                                      stroke-linejoin="round"
                                      d="M3 7h3l2-3h8l2 3h3v12H3V7z" />
                                <circle cx="12" cy="13" r="4" />
                            </svg>
                        </div>

                        <h3 class="text-lg font-bold group-hover:text-brand-orange transition">
                            {{ $category->name }}
                        </h3>

                        <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                            {{ $category->products_count }}
                            {{ $category->products_count === 1 ? 'product' : 'products' }}
                        </p>

                        <span class="inline-block text-sm font-semibold text-brand-orange mt-5">
                            Browse Products →
                        </span>

                    </a>

                @endforeach

            </div>

        @else

            <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-12 text-center">
                <h3 class="text-xl font-bold">No Categories Available</h3>

                <p class="text-gray-500 dark:text-gray-400 mt-2">
                    There are currently no product categories to display.
                </p>
            </div>

        @endif

    </section>

@endsection