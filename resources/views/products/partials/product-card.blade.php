<div class="bg-white rounded-xl shadow p-4 flex flex-col h-full">

    <img
        src="{{ $product['image'] ?? 'https://placehold.co/400x300' }}"
        alt="{{ $product['title'] ?? 'Product' }}"
        class="w-full h-48 object-cover rounded-lg mb-4"
    >

    <h3 class="text-lg font-bold mb-2">
        {{ $product['title'] ?? 'Product Name' }}
    </h3>

    <p class="text-gray-500 text-sm mb-4 flex-grow">
        {{ $product['description'] ?? 'Product description' }}
    </p>

    <p class="text-blue-600 font-bold mb-4">
        ${{ number_format((float) ($product['price'] ?? 0), 2) }}
    </p>

    <a
        href="{{ route('products.show', $product['id']) }}"
        class="block text-center bg-blue-600 text-white py-2 rounded-lg hover:bg-blue-700"
    >
        View Details
    </a>

</div>