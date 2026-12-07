
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product | Shutter Supply</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-50 text-gray-900">

    <!-- Navigation -->
    <nav class="bg-white border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-6 py-5 flex justify-between items-center">
            <a href="{{ route('products.index') }}" class="text-2xl font-bold">
                SHUTTER<span class="text-orange-600">SUPPLY.</span>
            </a>

            <a href="{{ route('products.index') }}"
               class="text-sm font-medium hover:text-orange-600">
                ← Back to Store
            </a>
        </div>
    </nav>

    <main class="max-w-3xl mx-auto px-6 py-12">

        <div class="mb-8">
            <p class="text-orange-600 uppercase tracking-widest text-xs font-bold">
                Inventory Management
            </p>
            <h1 class="text-3xl font-bold mt-2">Add New Product</h1>
            <p class="text-gray-500 mt-2">
                Fill in the product details below to add an item to your store.
            </p>
        </div>

        <div class="bg-white border border-gray-200 rounded-xl p-6 md:p-8">

            <!-- Validation Errors -->
            @if ($errors->any())
                <div class="bg-red-100 text-red-700 rounded-lg p-4 mb-6">
                    <p class="font-semibold mb-2">Please check the following:</p>
                    <ul class="list-disc list-inside text-sm">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="{{ route('products.store') }}"
                  method="POST"
                  enctype="multipart/form-data">

                @csrf

                <!-- Product Name -->
                <div class="mb-5">
                    <label for="name" class="block font-semibold text-sm mb-2">
                        Product Name
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name') }}"
                        placeholder="e.g. Canon EOS R50"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                </div>

                <!-- Category -->
                <div class="mb-5">
                    <label for="category_id" class="block font-semibold text-sm mb-2">
                        Category
                    </label>
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >
                        <option value="">Select a category</option>

                        @foreach ($categories as $category)
                            <option value="{{ $category->id }}"
                                {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Price and Stock -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">

                    <div>
                        <label for="price" class="block font-semibold text-sm mb-2">
                            Price (₱)
                        </label>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            value="{{ old('price') }}"
                            placeholder="0.00"
                            min="0"
                            step="0.01"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3
                                   focus:outline-none focus:ring-2 focus:ring-orange-500"
                        >
                    </div>

                    <div>
                        <label for="stock" class="block font-semibold text-sm mb-2">
                            Stock Quantity
                        </label>
                        <input
                            type="number"
                            id="stock"
                            name="stock"
                            value="{{ old('stock', 0) }}"
                            placeholder="0"
                            min="0"
                            required
                            class="w-full border border-gray-300 rounded-lg px-4 py-3
                                   focus:outline-none focus:ring-2 focus:ring-orange-500"
                        >
                    </div>

                </div>

                <!-- Description -->
                <div class="mb-5">
                    <label for="description" class="block font-semibold text-sm mb-2">
                        Product Description
                    </label>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        placeholder="Describe the product, its features, and specifications..."
                        class="w-full border border-gray-300 rounded-lg px-4 py-3
                               focus:outline-none focus:ring-2 focus:ring-orange-500"
                    >{{ old('description') }}</textarea>
                </div>

                <!-- Product Image -->
                <div class="mb-8">
                    <label for="image" class="block font-semibold text-sm mb-2">
                        Product Image
                    </label>
                    <input
                        type="file"
                        id="image"
                        name="image"
                        accept=".jpg,.jpeg,.png,.webp"
                        required
                        class="w-full border border-gray-300 rounded-lg px-4 py-3
                               file:mr-4 file:py-2 file:px-4 file:rounded-lg
                               file:border-0 file:bg-orange-100 file:text-orange-700
                               hover:file:bg-orange-200"
                    >
                    <p class="text-xs text-gray-500 mt-2">
                        Accepted formats: JPG, JPEG, PNG, WEBP. Maximum size: 5MB.
                    </p>
                </div>

                <!-- Buttons -->
                <div class="flex flex-col sm:flex-row gap-3">
                    <button
                        type="submit"
                        class="flex-1 bg-orange-600 text-white py-3 rounded-lg
                               font-semibold hover:bg-orange-700 transition"
                    >
                        Save Product
                    </button>

                    <a
                        href="{{ route('products.index') }}"
                        class="flex-1 text-center border border-gray-300 py-3
                               rounded-lg font-semibold hover:bg-gray-100 transition"
                    >
                        Cancel
                    </a>
                </div>

            </form>
        </div>

    </main>

</body>
</html>
