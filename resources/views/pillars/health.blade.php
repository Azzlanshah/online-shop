@extends('layouts.main')

@section('content')
    <section class="py-12 bg-black min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="mb-8 border-b border-gray-800 pb-4">
                <h1 class="text-3xl font-bold text-white">Pilar: {{ $pillar->name }}</h1>
                <p class="text-gray-400 mt-2">Kurasi produk terbaik untuk aspek {{ $pillar->name }}.</p>
            </div>
            
            @if($products->isEmpty())
                <div class="text-center py-20 text-gray-500">
                    Belum ada produk di pilar ini.
                </div>
            @else
                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
                    @foreach($products as $product)
                        <div class="bg-gray-900 border border-gray-800 rounded-lg overflow-hidden flex flex-col aspect-[3/4] hover:border-gray-600 transition-all shadow-lg group">
                            
                            <div class="w-full aspect-square relative bg-gray-800 overflow-hidden">
                                <img src="{{ asset('assets/images/' . $product->image) }}" alt="{{ $product->name }}" class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition-transform duration-300">
                            </div>
                            
                            <div class="p-4 flex flex-col flex-grow justify-between">
                                <div>
                                    <div class="flex flex-wrap gap-1 mb-1">
                                        @foreach($product->pillars->take(2) as $pillar)
                                            <span class="text-[9px] bg-gray-800 text-gray-300 px-1.5 py-0.5 rounded uppercase tracking-wider">{{ $pillar->name }}</span>
                                        @endforeach
                                    </div>
                                    
                                    <h3 class="font-bold text-sm sm:text-base text-white mb-1 line-clamp-1">{{ $product->name }}</h3>
                                    <p class="font-bold text-green-500 text-sm">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                                </div>
                                
                                <a href="#" class="block text-center mt-3 w-full bg-white text-black font-bold py-2 rounded text-xs sm:text-sm hover:bg-gray-300 transition-colors">
                                    Beli Sekarang
                                </a>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
@endsection