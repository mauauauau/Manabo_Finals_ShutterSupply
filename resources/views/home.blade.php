@extends('layouts.app')

@section('title', 'Home | Shutter Supply')

@section('content')

    <!-- Hero Section -->
    <section class="bg-brand-dark text-white">
        <div class="max-w-7xl mx-auto px-5 md:px-8 py-20 md:py-28">
            <div class="max-w-2xl">

                <p class="text-brand-orange uppercase tracking-widest text-sm font-semibold mb-4">
                    Capture every moment
                </p>

                <h1 class="text-4xl md:text-6xl font-bold leading-tight">
                    Gear up for your next great shot.
                </h1>

                <p class="text-gray-300 mt-6 text-base md:text-lg leading-relaxed">
                    Discover cameras, lenses, lighting equipment, and photography
                    accessories made for creators, enthusiasts, and professionals.
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="{{ route('shop') }}"
                       class="bg-brand-orange text-white px-7 py-3.5 rounded-lg font-semibold hover:bg-orange-600 transition">
                        Explore Products
                    </a>

                    <a href="{{ route('categories.index') }}"
                       class="border border-gray-500 text-white px-7 py-3.5 rounded-lg font-semibold hover:bg-white hover:text-brand-dark transition">
                        Browse Categories
                    </a>
                </div>

            </div>
        </div>
    </section>

    <!-- Shopping Benefits -->
    <section class="max-w-7xl mx-auto px-5 md:px-8 py-12">

        <div class="grid grid-cols-1 sm:grid-cols-3 gap-6">

            <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-6">
                <h3 class="font-bold text-lg">Quality Equipment</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Explore photography gear for different creative needs.
                </p>
            </div>

            <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-6">
                <h3 class="font-bold text-lg">Explore Different Categories</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Find cameras, lenses, and accessories in one place.
                </p>
            </div>

            <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-6">
                <h3 class="font-bold text-lg">Find Your Next Gear</h3>
                <p class="text-sm text-gray-500 dark:text-gray-400 mt-2">
                    Browse available products and compare your options.
                </p>
            </div>

        </div>

    </section>

    <!-- Featured Categories -->
    <section class="max-w-7xl mx-auto px-5 md:px-8 py-10">

        <div class="flex justify-between items-center mb-7">
            <div>
                <p class="text-brand-orange uppercase tracking-widest text-xs font-semibold">
                    Start exploring
                </p>

                <h2 class="text-2xl font-bold mt-2">
                    Shop by Category
                </h2>
            </div>

            <a href="{{ route('categories.index') }}"
               class="text-sm font-semibold text-brand-orange hover:underline">
                View All →
            </a>
        </div>

        <div class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-8">
            <p class="text-gray-500 dark:text-gray-400">
                Discover our available photography equipment categories.
            </p>

            <a href="{{ route('categories.index') }}"
               class="inline-block mt-5 bg-brand-dark dark:bg-brand-orange text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                Browse Categories
            </a>
        </div>

    </section>

    <!-- Call to Action -->
    <section class="max-w-7xl mx-auto px-5 md:px-8 py-10">
        <div class="bg-brand-orange rounded-2xl p-8 md:p-12 text-white">
            <h2 class="text-2xl md:text-3xl font-bold">
                Ready for your next creative project?
            </h2>

            <p class="mt-3 text-white/90 max-w-xl">
                Find the equipment that helps bring your photography ideas to life.
            </p>

            <a href="{{ route('shop') }}"
               class="inline-block mt-6 bg-white text-brand-dark px-6 py-3 rounded-lg font-bold hover:bg-gray-100 transition">
                Shop Now
            </a>
        </div>
    </section>

@endsection