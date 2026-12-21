
@extends('layouts.app')

@section('title', 'Product Details - Product Store')

@section('content')

    <div class="max-w-6xl mx-auto">

        <!-- Breadcrumb -->
        <div class="mb-6 text-sm text-gray-500">
            <a href="/" class="hover:text-blue-600">Home</a>
            <span class="mx-2">/</span>
            <a href="/products" class="hover:text-blue-600">Products</a>
            <span class="mx-2">/</span>
            <span class="text-gray-800 font-medium">Product Details</span>
        </div>

        <!-- Product Detail Card -->
        <div class="bg-white rounded-2xl shadow-lg overflow-hidden">

            <div class="grid grid-cols-1 md:grid-cols-2">

                <!-- Product Image -->
                <div class="bg-gray-50 p-6 md:p-10 flex items-center justify-center">

                    <img
                        src="https://placehold.co/600x500?text=Product+{{ $id }}"
                        alt="Product {{ $id }}"
                        class="w-full max-h-[450px] object-cover rounded-xl shadow-sm"
                    >

                </div>

                <!-- Product Information -->
                <div class="p-6 md:p-10 flex flex-col justify-center">

                    <!-- Category -->
                    <span class="text-blue-600 font-semibold uppercase tracking-widest text-sm mb-3">
                        Featured Product
                    </span>

                    <!-- Product Name -->
                    <h1 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">
                        Product {{ $id }}
                    </h1>

                    <!-- Rating -->
                    <div class="flex items-center gap-2 mb-5">
                        <span class="text-yellow-400 text-xl">★★★★★</span>
                        <span class="text-gray-500 text-sm">
                            (5.0 Customer Rating)
                        </span>
                    </div>

                    <!-- Price -->
                    <p class="text-3xl font-bold text-blue-600 mb-5">
                        ${{ number_format($id * 10, 2) }}
                    </p>

                    <!-- Description -->
                    <p class="text-gray-600 leading-relaxed mb-6">
                        Discover this amazing product from our collection.
                        Carefully selected to provide quality, value, and
                        a great experience for our customers.
                    </p>

                    <!-- Product Information -->
                    <div class="border-t border-b border-gray-200 py-5 mb-6 space-y-3">

                        <div class="flex justify-between">
                            <span class="text-gray-500">Product ID</span>
                            <span class="font-semibold text-gray-800">
                                #{{ $id }}
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Availability</span>
                            <span class="text-green-600 font-semibold">
                                In Stock
                            </span>
                        </div>

                        <div class="flex justify-between">
                            <span class="text-gray-500">Delivery</span>
                            <span class="font-semibold text-gray-800">
                                Available
                            </span>
                        </div>

                    </div>

                    <!-- Buttons -->
                    <div class="flex flex-col sm:flex-row gap-3">

                        <!-- Save Product Button -->
                        <button
                            type="button"
                            onclick="alert('Product saved successfully!')"
                            class="flex-1 bg-blue-600 text-white font-semibold py-3 px-6 rounded-lg hover:bg-blue-700 transition duration-300 shadow-md"
                        >
                            ♥ Save Product
                        </button>

                        <!-- Back Button -->
                        <a
                            href="/products"
                            class="flex-1 text-center border border-gray-300 text-gray-700 font-semibold py-3 px-6 rounded-lg hover:bg-gray-100 transition duration-300"
                        >
                            Back to Products
                        </a>

                    </div>

                </div>

            </div>

        </div>

        <!-- Additional Information -->
        <div class="grid grid-cols-1 sm:grid-cols-3 gap-5 mt-8">

            <div class="bg-white p-5 rounded-xl shadow-sm text-center">
                <div class="text-3xl mb-2">🚚</div>
                <h3 class="font-bold text-gray-900">Fast Delivery</h3>
                <p class="text-gray-500 text-sm mt-1">
                    Convenient delivery service.
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm text-center">
                <div class="text-3xl mb-2">✓</div>
                <h3 class="font-bold text-gray-900">Quality Products</h3>
                <p class="text-gray-500 text-sm mt-1">
                    Quality products for everyone.
                </p>
            </div>

            <div class="bg-white p-5 rounded-xl shadow-sm text-center">
                <div class="text-3xl mb-2">♡</div>
                <h3 class="font-bold text-gray-900">Customer Care</h3>
                <p class="text-gray-500 text-sm mt-1">
                    We care about your experience.
                </p>
            </div>

        </div>

    </div>

@endsection
