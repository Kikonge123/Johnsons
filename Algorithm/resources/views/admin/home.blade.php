@extends('admin.layout.adminlayout')

@section('content')

@if(session('success'))
    <div class="bg-green-100 text-green-700 p-3 rounded-lg mb-4">
        {{ session('success') }}
    </div>
@endif

<form action="{{ route('products.store') }}" method="POST" class="space-y-4">
    @csrf

    <div>
        <label for="name" class="block text-sm font-medium text-gray-700">
            Product Name
        </label>
        <input
            type="text"
            id="name"
            name="name"
            class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Enter product name"
        >
    </div>

    <div>
        <label for="price" class="block text-sm font-medium text-gray-700">
            Price
        </label>
        <input
            type="number"
            id="price"
            name="price"
            class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2 focus:outline-none focus:ring-2 focus:ring-blue-500"
            placeholder="Enter price"
        >
    </div>

    <div>
        <label for="category" class="block text-sm font-medium text-gray-700">
            Category
        </label>
        <select
            id="category"
            name="category"
            class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"
        >
            <option value="">Select Category</option>
            <option value="Electronics">Electronics</option>
            <option value="Clothing">Clothing</option>
            <option value="Furniture">Furniture</option>
        </select>
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-gray-700">
            Description
        </label>
        <textarea
            id="description"
            name="description"
            rows="4"
            class="mt-1 w-full border border-gray-300 rounded-lg px-3 py-2"
            placeholder="Enter description"
        ></textarea>
    </div>

    <button
        type="submit"
        class="bg-blue-500 text-white px-5 py-2 rounded-lg hover:bg-blue-600"
    >
        Add Product
    </button>
</form>

<!-- Products Table -->
<div class="mt-10">

    <h2 class="text-2xl font-bold mb-4">All Products</h2>

    <table class="w-full border border-gray-300">
        <thead class="bg-gray-200">
            <tr>
                <th class="border p-3">ID</th>
                <th class="border p-3">Name</th>
                <th class="border p-3">Category</th>
                <th class="border p-3">Price</th>
                <th class="border p-3">Description</th>
                <th class="border p-3">Actions</th>
            </tr>
        </thead>

        <tbody>

            @forelse($products as $product)

                <tr class="text-center hover:bg-gray-100">

                    <td class="border p-3">{{ $product->id }}</td>

                    <td class="border p-3">{{ $product->name }}</td>

                    <td class="border p-3">{{ $product->category }}</td>

                    <td class="border p-3">{{ $product->price }}</td>

                    <td class="border p-3">{{ $product->description }}</td>

                    <td class="border p-3">

                        <a href="{{ route('products.edit', $product->id) }}"
                           class="bg-yellow-500 text-white px-3 py-1 rounded hover:bg-yellow-600">
                            Edit
                        </a>

                        <form action="{{ route('products.destroy', $product->id) }}"
                              method="POST"
                              class="inline">

                            @csrf
                            @method('DELETE')

                            <button
                                type="submit"
                                onclick="return confirm('Are you sure you want to delete this product?')"
                                class="bg-red-500 text-white px-3 py-1 rounded hover:bg-red-600">
                                Delete
                            </button>

                        </form>

                    </td>

                </tr>

            @empty

                <tr>
                    <td colspan="6" class="text-center p-4">
                        No products found.
                    </td>
                </tr>

            @endforelse

        </tbody>

    </table>

</div>

@endsection