@extends('layouts.main')

@section('content')
    <section class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 border-b border-gray-800 pb-4">
                <h1 class="text-3xl font-bold text-white">Pilar: {{ $pillar->name }}</h1>
                <p class="text-gray-400 mt-2">Kurasi produk terbaik untuk aspek {{ $pillar->name }}.</p>
            </div>

            @if ($products->isEmpty())
                <div class="text-center py-20 text-gray-500">
                    Belum ada produk di pilar ini.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach ($products as $product)
                        <a href="{{ route('products.detail', $product->slug) }}"
                            class="bg-gray-900 border border-gray-800 rounded-lg overflow-hidden flex flex-col aspect-[3/4] hover:border-gray-600 transition-all shadow-lg group block">
                            <div class="w-full aspect-square relative bg-gray-800 overflow-hidden">
                                <img src="{{ asset('assets/images/' . $product->image_path) }}"
                                    class="absolute inset-0 w-full h-full object-cover">
                            </div>
                            <div class="p-4">
                                <h3 class="font-bold text-sm text-white line-clamp-1">{{ $product->name }}</h3>
                                <p class="font-bold text-green-500 text-sm mt-1">
                                    Rp{{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection