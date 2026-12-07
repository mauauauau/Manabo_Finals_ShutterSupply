@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto px-4 py-10">

    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
        <div>
            <h1 class="text-3xl font-bold text-brand-dark dark:text-white">Your Shopping Cart</h1>
            <p class="text-gray-500 dark:text-gray-400 mt-2">Review the items you want to purchase.</p>
        </div>

        @if (count($cart) > 0)
            <form action="{{ route('cart.clear') }}" method="POST"
                  onsubmit="return confirm('Are you sure you want to clear your cart?')">
                @csrf
                @method('DELETE')
                <button type="submit"
                        class="text-sm text-red-600 hover:text-red-700 font-semibold">
                    Clear Cart
                </button>
            </form>
        @endif
    </div>

    {{-- Success and error messages --}}
    @if (session('success'))
        <div class="bg-green-100 text-green-700 px-4 py-3 rounded-lg mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 px-4 py-3 rounded-lg mb-6">
            @foreach ($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    @if (count($cart) === 0)
        <div class="bg-white dark:bg-gray-800 rounded-xl p-10 text-center shadow-sm">
            <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-2">
                Your cart is empty
            </h2>
            <p class="text-gray-500 dark:text-gray-400 mb-6">
                You haven't added any products yet.
            </p>
            <a href="{{ route('shop') }}"
               class="inline-block bg-brand-orange text-white px-6 py-3 rounded-lg font-semibold hover:opacity-90">
                Browse Products
            </a>
        </div>
    @else

        @php
            $subtotal = 0;
        @endphp

        <div class="space-y-4">
            @foreach ($cart as $productId => $quantity)
                @if (isset($products[$productId]))
                    @php
                        $product = $products[$productId];
                        $lineTotal = $product->price * $quantity;
                        $subtotal += $lineTotal;
                    @endphp

                    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-5 flex flex-col md:flex-row md:items-center gap-5">

                        {{-- Product image --}}
                        <div class="w-full md:w-28 h-28 bg-gray-100 dark:bg-gray-700 rounded-lg overflow-hidden flex-shrink-0">
                            @if ($product->image)
                                <img src="{{ asset('storage/' . $product->image) }}"
                                     alt="{{ $product->name }}"
                                     class="w-full h-full object-cover">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-gray-400 text-sm">
                                    No Image
                                </div>
                            @endif
                        </div>

                        {{-- Product information --}}
                        <div class="flex-1">
                            <h3 class="font-bold text-lg text-gray-800 dark:text-white">
                                {{ $product->name }}
                            </h3>

                            <p class="text-gray-500 dark:text-gray-400 text-sm mt-1">
                                Unit Price: ₱{{ number_format($product->price, 2) }}
                            </p>

                            <p class="text-gray-500 dark:text-gray-400 text-sm">
                                Available Stock: {{ $product->stock }}
                            </p>
                        </div>

                        {{-- Quantity update --}}
                        <div class="flex flex-wrap items-center gap-4">
                            <form action="{{ route('cart.update', $product->id) }}"
                                  method="POST"
                                  class="flex items-center gap-2">
                                @csrf
                                @method('PATCH')

                                <input type="number"
                                       name="quantity"
                                       value="{{ $quantity }}"
                                       min="1"
                                       max="{{ $product->stock }}"
                                       required
                                       class="w-20 border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg px-3 py-2">

                                <button type="submit"
                                        class="bg-brand-dark text-white px-4 py-2 rounded-lg text-sm hover:opacity-90">
                                    Update
                                </button>
                            </form>

                            <div class="text-right">
                                <p class="text-xs text-gray-500 dark:text-gray-400">Total</p>
                                <p class="font-bold text-brand-orange">
                                    ₱{{ number_format($lineTotal, 2) }}
                                </p>
                            </div>

                            {{-- Remove product --}}
                            <form action="{{ route('cart.remove', $product->id) }}"
                                  method="POST">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                        class="text-red-500 hover:text-red-700 text-sm font-semibold">
                                    Remove
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            @endforeach
        </div>

        {{-- Cart summary --}}
        <div class="mt-8 flex justify-end">
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 w-full md:w-80">
                <div class="flex justify-between items-center mb-4">
                    <span class="text-gray-600 dark:text-gray-300">Subtotal</span>
                    <span class="text-xl font-bold text-brand-dark dark:text-white">
                        ₱{{ number_format($subtotal, 2) }}
                    </span>
                </div>

                <p class="text-xs text-gray-500 dark:text-gray-400 mb-5">
                    Shipping and other charges are not included.
                </p>

                <a href="{{ route('shop') }}"
                   class="block text-center bg-brand-orange text-white px-5 py-3 rounded-lg font-semibold hover:opacity-90">
                    Continue Shopping
                </a>
            </div>
        </div>

    @endif
</div>
@endsection