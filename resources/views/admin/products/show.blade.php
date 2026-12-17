@extends('layouts.main')

@section('content')
    <section class="py-12 min-h-screen">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8">

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-gray-900 p-6 rounded-lg border border-gray-800">

                @if (str_contains($product->image_path, 'products/'))
                    <img src="{{ Storage::disk('cloudinary')->url($product->image_path) }}" alt="{{ $product->name }}"
                        class="w-full aspect-square object-cover rounded bg-gray-800">
                @else
                    <img src="{{ asset('assets/images/' . $product->image_path) }}" alt="{{ $product->name }}"
                        class="w-full aspect-square object-cover rounded bg-gray-800">
                @endif
                {{-- <img src="{{ asset('assets/images/' . $product->image_path) }}" alt="{{ $product->name }}"
                    class="w-full aspect-square object-cover rounded bg-gray-800"> --}}

                <div class="flex flex-col justify-between">
                    <div>
                        <h1 class="text-2xl font-bold mb-2">
                            {{ $product->name }}
                        </h1>

                        <p class="text-green-400 text-xl font-bold mb-4">
                            Rp{{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-400 text-sm mb-6">
                            {{ $product->description }}
                        </p>
                    </div>

                    <div class="grid grid-cols-2 gap-4">
                        {{-- Tombol Beli --}}
                        <a href="{{ route('checkout.index', ['product_id' => $product->id]) }}">
                            <button
                                class="w-full bg-yellow-300 text-black text-center py-2 rounded font-bold text-sm hover:bg-yellow-400">
                                Beli
                            </button>
                        </a>

                        {{-- Tombol Tambah Ke Keranjang --}}
                        <div id="app">
                            <add-to-cart product-id="{{ $product->id }}"></add-to-cart>

                            <toast-container></toast-container>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
