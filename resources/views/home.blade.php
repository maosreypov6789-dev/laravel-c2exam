
@extends('layouts.app')

@section('title', 'Home - Product Store')

@section('content')

    <!-- Hero Section -->
    <section class="bg-blue-100 rounded-2xl p-6 sm:p-8 md:p-12 lg:p-16 text-center mb-10">

        <p class="text-blue-600 font-semibold uppercase tracking-widest text-sm mb-3">
            Welcome to Our Store
        </p>

        <h1 class="text-3xl sm:text-4xl md:text-5xl lg:text-6xl font-bold text-blue-900 mb-4">
            Discover Your Favorite Products
        </h1>

        <p class="text-gray-600 text-sm sm:text-base md:text-lg max-w-2xl mx-auto mb-7">
            Explore our collection of amazing products and find exactly what you need.
        </p>

        <a href="/products"
           class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700 transition">
            Explore Products
        </a>

    </section>

    <!-- Featured Products -->
    <section>

        <!-- Section Heading -->
        <div class="flex flex-col sm:flex-row sm:justify-between sm:items-center gap-3 mb-6">

            <div>
                <h2 class="text-2xl sm:text-3xl font-bold text-gray-900">
                    Featured Products
                </h2>

                <p class="text-gray-500 text-sm mt-1">
                    Check out our popular products.
                </p>
            </div>

            <a href="/products"
               class="text-blue-600 font-semibold hover:underline">
                View All Products →
            </a>

        </div>

        <!-- Responsive Product Grid -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5 md:gap-6">

            @for ($i = 1; $i <= 4; $i++)

                @php
                    $product = [
                        'id' => $i,
                        'title' => 'Product ' . $i,
                        'description' => 'Discover this amazing product from our collection.',
                        'price' => $i * 10,
                        'image' => 'https://placehold.co/400x300?text=Product+' . $i,
                    ];
                @endphp

                @include('products.partials.product-card', [
                    'product' => $product
                ])

            @endfor

        </div>

    </section>

@endsection
