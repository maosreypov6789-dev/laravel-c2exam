```blade
@extends('layouts.app')

@section('title', 'Add Product')

@section('content')

<div class="max-w-2xl mx-auto bg-white rounded-xl shadow-lg p-8">

    <h1 class="text-3xl font-bold text-gray-900 mb-2">
        Add New Product
    </h1>

    <p class="text-gray-500 mb-8">
        Fill in the information below.
    </p>

    <form action="{{ route('products.store') }}" method="POST">
        @csrf

        <!-- Product Name -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">
                Product Name
            </label>
            <input type="text" name="name"
                class="w-full border rounded-lg p-3"
                placeholder="Enter product name" required>
        </div>

        <!-- Price -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">
                Price ($)
            </label>
            <input type="number" name="price" step="0.01"
                class="w-full border rounded-lg p-3"
                placeholder="Enter price" required>
        </div>

        <!-- Description -->
        <div class="mb-5">
            <label class="block mb-2 font-semibold">
                Description
            </label>
            <textarea name="description"
                class="w-full border rounded-lg p-3"
                placeholder="Enter description"></textarea>
        </div>

        <button type="submit"
            class="w-full bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700">
            Save Product
        </button>

    </form>

</div>

@endsection
```