@extends('layouts.app')

@section('title', 'Edit Product | Shutter Supply')

@section('content')

<section class="max-w-3xl mx-auto px-5 md:px-8 py-12">

    <div class="mb-8">
        <h1 class="text-3xl font-bold">Edit Product</h1>
        <p class="text-gray-500 dark:text-gray-400 mt-2">
            Update the product information below.
        </p>
    </div>

    @if ($errors->any())
        <div class="bg-red-100 text-red-700 rounded-lg p-4 mb-6">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('products.update', $product->id) }}"
          method="POST"
          enctype="multipart/form-data"
          class="bg-white dark:bg-[#22272B] border border-gray-200 dark:border-gray-700 rounded-xl p-6 space-y-5">

        @csrf
        @method('PUT')

        <div>
            <label class="block font-semibold mb-2">Product Name</label>
            <input type="text" name="name"
                   value="{{ old('name', $product->name) }}"
                   required
                   class="w-full border border-gray-300 dark:border-gray-600 bg-transparent rounded-lg px-4 py-3">
        </div>

        <div>
            <label class="block font-semibold mb-2">Category</label>
            <select name="category_id" required
                    class="w-full border border-gray-300 dark:border-gray-600 bg-white dark:bg-[#22272B] rounded-lg px-4 py-3">

                @foreach ($categories as $category)
                    <option value="{{ $category->id }}"
                        {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                        {{ $category->name }}
                    </option>
                @endforeach

            </select>
        </div>

        <div>
            <label class="block font-semibold mb-2">Price (₱)</label>
            <input type="number" name="price" step="0.01" min="0"
                   value="{{ old('price', $product->price) }}"
                   required
                   class="w-full border border-gray-300 dark:border-gray-600 bg-transparent rounded-lg px-4 py-3">
        </div>

        <div>
            <label class="block font-semibold mb-2">Stock</label>
            <input type="number" name="stock" min="0"
                   value="{{ old('stock', $product->stock) }}"
                   required
                   class="w-full border border-gray-300 dark:border-gray-600 bg-transparent rounded-lg px-4 py-3">
        </div>

        <div>
            <label class="block font-semibold mb-2">Description</label>
            <textarea name="description" rows="4"
                      class="w-full border border-gray-300 dark:border-gray-600 bg-transparent rounded-lg px-4 py-3">{{ old('description', $product->description) }}</textarea>
        </div>

        <div>
            <label class="block font-semibold mb-2">Current Product Image</label>

            @if ($product->image)
                <img src="{{ asset('storage/' . $product->image) }}"
                     alt="{{ $product->name }}"
                     class="h-40 w-40 object-contain bg-gray-100 rounded-lg p-2 mb-3">
            @else
                <p class="text-sm text-gray-500 mb-3">No image uploaded.</p>
            @endif

            <label class="block font-semibold mb-2">Replace Image (Optional)</label>
            <input type="file" name="image" accept="image/*"
                   class="w-full text-sm">
            <p class="text-xs text-gray-500 mt-2">
                Leave empty to keep the current image. Maximum size: 5MB.
            </p>
        </div>

        <div class="flex flex-col sm:flex-row gap-3 pt-4">
            <button type="submit"
                    class="flex-1 bg-brand-orange text-white rounded-lg py-3 font-semibold hover:bg-orange-600">
                Save Changes
            </button>

            <a href="{{ route('products.index') }}"
               class="flex-1 text-center border border-gray-300 dark:border-gray-600 rounded-lg py-3 font-semibold hover:bg-gray-100 dark:hover:bg-gray-700">
                Cancel
            </a>
        </div>

    </form>

</section>

@endsection