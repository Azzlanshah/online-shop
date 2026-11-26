@extends('layouts.main')

@section('content')

    <section class="py-20 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-3 gap-12 items-center">
                <!-- Teks -->
                <div class="md:col-span-2">
                    <h1 class="text-4xl md:text-6xl font-bold mb-4">Tentang Kami</h1>
                    <p class="text-gray-400 text-lg mb-4">Grow in Every Aspect.</p>
                    <p class="text-gray-400 leading-relaxed max-w-2xl">
                        LOTUS bukan sekadar toko yang menjual barang. Kami adalah kurator pertumbuhan — memastikan setiap produk yang kami rekomendasikan adalah satu langkah kecil menuju versi diri yang lebih baik.
                    </p>
                </div>

                <!-- Logo (Ukuran disesuaikan agar pas) -->
                <div class="md:col-span-1 flex flex-col items-center md:items-center justify-center">
                    <img src="{{ asset('assets/logo/logo_master_no-bg.png') }}" alt="Lotus Logo" class="w-48 md:w-64 max-w-full object-contain mb-4">
                    <span class="text-xl md:text-2xl font-black tracking-widest uppercase text-white">Lotus</span>
                </div>
            </div>

        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="max-w-3xl">
                <h2 class="text-2xl font-bold mb-4">Filosofi Teratai</h2>
                <p class="text-gray-400 mb-4 leading-relaxed">
                    Filosofi LOTUS berasal dari bunga teratai yang tumbuh dari air berlumpur menjadi bunga yang indah.
                </p>
                <p class="text-gray-400 mb-4 leading-relaxed">
                    Bunga LOTUS memiliki 10 kelopak, masing-masing mewakili satu aspek penting dalam kehidupan manusia. Manusia yang utuh adalah manusia yang bertumbuh di semua sisi kehidupannya.
                </p>
            </div>
        </div>
    </section>

    <section class="py-16 border-t border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <h2 class="text-2xl font-bold mb-8">Perjalanan Kami</h2>
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div class="border border-gray-800 p-6 rounded">
                    <span class="bg-white text-black px-3 py-1 text-sm font-bold rounded-full mb-4 inline-block">Fase 1 (Sekarang)</span>
                    <h3 class="text-xl font-bold mb-2">Kurator Produk Pilihan</h3>
                    <p class="text-gray-400 text-sm">Kami merekomendasikan produk pilihan dari berbagai kategori yang relevan dan bermanfaat.</p>
                </div>

                <div class="border border-gray-800 p-6 rounded">
                    <span class="bg-gray-700 text-white px-3 py-1 text-sm font-bold rounded-full mb-4 inline-block">Fase 2 (Masa Depan)</span>
                    <h3 class="text-xl font-bold mb-2">Produk Lotus Sendiri</h3>
                    <p class="text-gray-400 text-sm">LOTUS akan mulai membuat produk sendiri di tiap pilar (contoh: LOTUS Health, LOTUS Style).</p>
                </div>
            </div>
        </div>
    </section>

@endsection