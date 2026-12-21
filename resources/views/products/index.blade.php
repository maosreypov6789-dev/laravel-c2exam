
@extends('layouts.app')

@section('title', 'Products - Product Store')

@section('content')

    <!-- Page Heading -->
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-gray-900">
            All Products
        </h1>

        <p class="text-gray-500 mt-2">
            Explore our collection of products.
        </p>
    </div>

    <!-- Product Grid -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">

        @for ($i = 1; $i <= 12; $i++)

            @php
                $product = [
                    'id' => $i,
                    'title' => 'Product ' . $i,
                    'description' => 'Sample product description.',
                    'price' => $i * 10,
                    'image' => 'https://placehold.co/400x300?text=Product+' . $i,
                ];
            @endphp

            @include('products.partials.product-card', [
                'product' => $product
            ])

        @endfor

    </div>

@endsection
