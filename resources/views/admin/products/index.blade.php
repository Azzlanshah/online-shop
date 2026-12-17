@extends('layouts.admin')

@section('content')
    <div class="flex justify-between mb-4">
        <div>
            <h1>Daftar Produk</h1>
        </div>
        <a href="{{ route('admin.products.create') }}" class="flex gap-2">
            <img src="{{ asset('assets/icons/add_circle.svg') }}" alt="" class="w-6 h-6 brightness-0 invert">
            <p>Tambah Produk</p>
        </a>
    </div>
    @if (session()->has('successProductCreate'))
        <div class="w-full mx-auto rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 mb-4">
            {{ session('successProductCreate') }}
        </div>
    @endif
    @if (session()->has('successProductUpdate'))
        <div class="w-full mx-auto rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 mb-4">
            {{ session('successProductUpdate') }}
        </div>
    @endif
    @if (session()->has('successProductDelete'))
        <div class="w-full mx-auto rounded-lg border border-green-200 bg-green-50 p-4 text-sm text-green-800 mb-4">
            {{ session('successProductDelete') }}
        </div>
    @endif
    <table class="bg-gray-900 table-auto border-collapse border border-gray-400">
        <thead>
            <tr>
                <th class="border border-gray-300 min-w-[80px]">No</th>
                <th class="border border-gray-300 min-w-[120px]">Name</th>
                <th class="border border-gray-300 min-w-[250px]">Description</th>
                <th class="border border-gray-300 min-w-[80px]">Price</th>
                <th class="border border-gray-300 min-w-[120px]">Image</th>
                <th class="border border-gray-300 min-w-[80px]">Stock</th>
                <th class="border border-gray-300 min-w-[80px]">Active</th>
                <th class="border border-gray-300 min-w-[80px]">Trending</th>
                <th class="border border-gray-300 min-w-[80px]">Best Seller</th>
                <th class="border border-gray-300 min-w-[80px]">Featured</th>
                <th class="border border-gray-300 min-w-[80px]">Pillar</th>
                <th class="border border-gray-300 min-w-[120px]">Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td class="p-2 border border-gray-300 text-center">{{ $loop->iteration }}</td>
                    <td class="p-2 border border-gray-300">{{ $product->name }}</td>
                    <td class="p-2 border border-gray-300">{{ $product->description }}</td>
                    <td class="p-2 border border-gray-300 text-center">
                        Rp{{ number_format($product->price, 0, ',', '.') }}</td>
                    <td class="border border-gray-300">
                        @if (str_contains($product->image_path, 'products/'))
                            <img src="{{ Storage::disk('cloudinary')->url($product->image_path) }}"
                                alt="{{ $product->name }}" class="w-full aspect-square object-cover">
                        @else
                            <img src="{{ asset('assets/images/' . $product->image_path) }}" alt="{{ $product->name }}"
                                class="w-full aspect-square object-cover">
                        @endif
                    </td>
                    <td class="p-2 border border-gray-300 text-center">{{ $product->stock }}</td>
                    <td class="p-2 border border-gray-300 text-center">{{ $product->is_active ? 'Yes' : 'No' }}</td>
                    <td class="p-2 border border-gray-300 text-center">{{ $product->is_trending ? 'Yes' : 'No' }}
                    </td>
                    <td class="p-2 border border-gray-300 text-center">{{ $product->is_best_seller ? 'Yes' : 'No' }}
                    </td>
                    <td class="p-2 border border-gray-300 text-center">{{ $product->is_featured ? 'Yes' : 'No' }}
                    </td>
                    <td class="p-2 border border-gray-300 text-center">
                        @foreach ($product->pillars as $pillar)
                            {{ $pillar->name }}

                            @if (!$loop->last)
                                ,
                            @endif
                        @endforeach
                    </td>
                    <td class="p-2 border border-gray-300">
                        <div class="flex justify-between items-center">
                            <a href="{{ route('admin.products.show', $product->id) }}">
                                <img src="{{ asset('assets/icons/visibility.svg') }}" alt=""
                                    class="w-6 h-6 brightness-0 invert">
                            </a>
                            <a href="{{ route('admin.products.edit', $product->id) }}">
                                <img src="{{ asset('assets/icons/edit.svg') }}" alt=""
                                    class="w-6 h-6 brightness-0 invert">
                            </a>
                            <form action="{{ route('admin.products.destroy', $product->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button>
                                    <img src="{{ asset('assets/icons/delete.svg') }}" alt=""
                                        class="w-6 h-6 brightness-0 invert">
                                </button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection
