@extends('layouts.main')

@section('content')
    <section class="py-12 bg-gray-950 min-h-screen text-white">
        <div class="max-w-4xl mx-auto px-4">

            @if (session('success'))
                <div class="bg-green-600 text-white p-3 rounded mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 bg-gray-900 p-6 rounded-lg border border-gray-800">

                <img src="{{ asset('assets/images/' . $product->image) }}" alt="{{ $product->name }}"
                    class="w-full aspect-square object-cover rounded bg-gray-800">

                <div class="flex flex-col justify-between">
                    <div>
                        <h1 class="text-2xl font-bold mb-2">
                            {{ $product->name }}
                        </h1>

                        <p class="text-green-400 text-xl font-bold mb-4">
                            Rp {{ number_format($product->price, 0, ',', '.') }}
                        </p>

                        <p class="text-gray-400 text-sm mb-6">
                            {{ $product->description }}
                        </p>
                    </div>

                    <div class="flex gap-4">

                        {{-- Tombol Beli Sekarang --}}
                        <button
                            class="flex-1 bg-yellow-300 text-black text-center py-2 rounded font-bold text-sm hover:bg-yellow-400">
                            Beli Sekarang
                        </button>

                        {{-- Tombol Tambah Keranjang --}}
                        <form action="{{ route('cart.add', $product->id) }}" method="POST" class="flex-1">
                            @csrf
                            <button type="submit"
                                class="w-full bg-white text-black text-center py-2 rounded font-bold text-sm hover:bg-gray-300">
                                + Keranjang
                            </button>
                        </form>

                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
