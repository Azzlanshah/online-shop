@extends('layouts.main')

@section('content')

    <!-- Hero Section -->
    <section class="bg-black py-20 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-5xl md:text-7xl font-bold mb-6">Grow in Every Aspect.</h1>
            <p class="text-gray-400 mb-8 max-w-2xl mx-auto">
                Kurasi produk terbaik dari berbagai pilar kehidupan, untuk membantu Anda menjadi versi terbaik dari diri Anda.
            </p>
            <div class="space-x-4">
                <a href="/product" class="bg-white text-black px-8 py-3 font-bold rounded hover:bg-gray-300 transition-colors">Lihat Produk</a>
                <a href="/about-us" class="border border-white px-8 py-3 font-bold rounded hover:bg-gray-800 transition-colors">Tentang Kami</a>
            </div>
        </div>
    </section>

    <!-- 10 Pilar -->
    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-3xl font-bold text-center mb-8">10 Pilar Kehidupan</h2>
            
            <div class="grid grid-cols-2 md:grid-cols-5 gap-3">
                <a href="/product/pillar/health" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #0F6B4C;">Health</a>
                <a href="/product/pillar/finance" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #B8860B;">Finance</a>
                <a href="/product/pillar/knowledge" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #16325C;">Knowledge</a>
                <a href="/product/pillar/relationships" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #7A2340;">Relationships</a>
                <a href="/product/pillar/career" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #10182B;">Career</a>
                <a href="/product/pillar/mindset" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #4B2E6E;">Mindset</a>
                <a href="/product/pillar/lifestyle" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #1F5C57;">Lifestyle</a>
                <a href="/product/pillar/purpose" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #204D34;">Purpose</a>
                <a href="/product/pillar/home" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #3A3F47;">Home</a>
                <a href="/product/pillar/style" class="block p-4 rounded text-center text-white font-bold hover:opacity-80 transition-opacity" style="background-color: #5A2A52;">Style</a>
            </div>
        </div>
    </section>

    <!-- Produk Terbaru -->
    <section class="py-16 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between items-center mb-8">
                <!-- JUDUL DIGANTI DI SINI -->
                <h2 class="text-3xl font-bold">Produk Terbaru</h2>
                <a href="/product" class="text-sm text-gray-400 hover:text-white underline transition-colors">Lihat Semua</a>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-5 gap-4">
                @foreach($latestProducts as $product)
                    <div class="bg-gray-900 border border-gray-800 rounded-lg overflow-hidden flex flex-col aspect-[3/4] hover:border-gray-600 transition-all shadow-lg group">
                        
                        <div class="w-full aspect-square relative bg-gray-800 overflow-hidden">
                            <img src="{{ asset('assets/images/' . $product->image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                        </div>
                        
                        <div class="p-3 flex flex-col flex-grow justify-between">
                            <div>
                                <div class="flex flex-wrap gap-1 mb-1">
                                    @foreach($product->pillars->take(2) as $pillar)
                                        <span class="text-[9px] bg-gray-800 text-gray-300 px-1.5 py-0.5 rounded uppercase tracking-wider">{{ $pillar->name }}</span>
                                    @endforeach
                                </div>
                                
                                <h3 class="font-bold text-sm text-white mb-1 line-clamp-1" title="{{ $product->name }}">{{ $product->name }}</h3>
                                <p class="font-bold text-green-500 text-xs sm:text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                            </div>
                            
                            <a href="#" class="block text-center mt-3 w-full bg-white text-black font-bold py-1.5 rounded text-[10px] sm:text-xs hover:bg-gray-300 transition-colors">
                                Beli Sekarang
                            </a>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

@endsection