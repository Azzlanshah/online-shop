@extends('layouts.main')

@section('content')
    <!-- Hero Section -->
    <section class="bg-black py-20 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-7xl font-bold mb-6">Grow in Every Aspect.</h1>
            <p class="text-gray-400 mb-8 max-w-2xl mx-auto">
                Kurasi produk terbaik dari berbagai pilar kehidupan, untuk membantu Anda menjadi versi terbaik dari diri
                Anda.
            </p>
            <div class="space-x-4">
                <a href="{{ route('products.catalog') }}"
                    class="bg-white text-black px-8 py-3 font-bold rounded hover:bg-gray-300 transition-colors">Lihat
                    Produk</a>
                <a href="{{ route('about-us') }}"
                    class="border border-white px-8 py-3 font-bold rounded hover:bg-gray-800 transition-colors">Tentang
                    Kami</a>
            </div>
        </div>
    </section>

    <!-- 10 Pilar -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8">10 Pilar Kehidupan</h2>

            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <a href="/products/pillar/health"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #0F6B4C;">Health</a>
                <a href="/products/pillar/finance"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #B8860B;">Finance</a>
                <a href="/products/pillar/knowledge"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #16325C;">Knowledge</a>
                <a href="/products/pillar/relationships"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #7A2340;">Relationships</a>
                <a href="/products/pillar/career"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #10182B;">Career</a>
                <a href="/products/pillar/mindset"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #4B2E6E;">Mindset</a>
                <a href="/products/pillar/lifestyle"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #1F5C57;">Lifestyle</a>
                <a href="/products/pillar/purpose"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #204D34;">Purpose</a>
                <a href="/products/pillar/home"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #3A3F47;">Home</a>
                <a href="/products/pillar/style"
                    class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity"
                    style="background-color: #5A2A52;">Style</a>
            </div>
        </div>
    </section>

    <!-- Produk Terbaru -->
    <section class="py-16 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <!-- JUDUL DIGANTI DI SINI -->
                <h2 class="text-3xl font-bold">Produk Terbaru</h2>
                <a href="{{ route('products.catalog') }}" class="text-sm text-gray-400 hover:text-white underline transition-colors">Lihat
                    Semua</a>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach ($latestProducts as $product)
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
        </div>
    </section>
@endsection
