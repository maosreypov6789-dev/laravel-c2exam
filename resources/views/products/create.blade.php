
@extends('layouts.app')

@section('title', 'Add Product - Product Store')

@section('content')

    <div class="max-w-2xl mx-auto bg-white rounded-xl shadow p-8">

        <h1 class="text-3xl font-bold text-gray-900 mb-2">
            Add New Product
        </h1>

        <p class="text-gray-500 mb-8">
            Fill in the information below to add a new product.
        </p>

        <form action="#" method="POST">

            @csrf

            <!-- Product Name -->
            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Product Name
                </label>

                <input
                    type="text"
                    name="title"
                    placeholder="Enter product name"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Price -->
            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Price
                </label>

                <input
                    type="number"
                    name="price"
                    placeholder="Enter product price"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Description -->
            <div class="mb-5">
                <label class="block font-semibold mb-2">
                    Description
                </label>

                <textarea
                    name="description"
                    rows="4"
                    placeholder="Enter product description"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                ></textarea>
            </div>

            <!-- Image -->
            <div class="mb-6">
                <label class="block font-semibold mb-2">
                    Image URL
                </label>

                <input
                    type="url"
                    name="image"
                    placeholder="Enter image URL"
                    class="w-full border rounded-lg p-3 focus:outline-none focus:ring-2 focus:ring-blue-500"
                >
            </div>

            <!-- Buttons -->
            <div class="flex gap-4">
                <button
                    type="submit"
                    class="flex-1 bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700"
                >
                    Save Product
                </button>

                <a
                    href="/products"
                    class="flex-1 text-center border py-3 rounded-lg hover:bg-gray-100"
                >
                    Cancel
                </a>
            </div>

        </form>

    </div>

@endsection
