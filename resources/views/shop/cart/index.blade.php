@extends('layouts.main')

@section('content')
    <section class="py-12 min-h-screen">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h1 class="text-3xl font-bold mb-8 border-b border-gray-800 pb-4">
                @auth
                    Keranjang Belanja {{ auth()->user()->name }}
                @else
                    Keranjang Belanja Anda
                @endauth
            </h1>

            @if (session('success'))
                <div class="bg-green-600 text-white p-3 rounded mb-6 text-sm">
                    {{ session('success') }}
                </div>
            @endif

            @if (empty($cart))
                {{-- Jika keranjang kosong --}}
                <div class="text-center py-20 text-gray-500">
                    <p class="mb-4">Keranjang belanjaanmu masih kosong.</p>
                    <a href="{{ route('products.index') }}"
                        class="bg-white text-black px-6 py-2 rounded font-bold text-sm hover:bg-gray-300">
                        Cari Produk
                    </a>
                </div>
            @else
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
                    {{-- Atas --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[700px]">
                            <thead>
                                <tr class="border-b border-gray-800 text-gray-400 text-lg">
                                    <th class="pb-3">Produk</th>
                                    <th class="pb-3">Harga</th>
                                    <th class="pb-3">Jumlah</th>
                                    <th class="pb-3">Total Harga</th>
                                    <th class="pb-3 text-center">Aksi</th>
                                </tr>
                            </thead>

                            <tbody class="divide-y divide-gray-800">
                                @php
                                    $totalSemua = 0;
                                @endphp

                                @foreach ($cart as $id => $item)
                                    @php
                                        $subtotal = $item['price'] * $item['quantity'];
                                        $totalSemua += $subtotal;
                                    @endphp
                                    <tr>
                                        {{-- Produk --}}
                                        <td class="py-4">
                                            <div class="flex items-center gap-4">
                                                {{-- Gambar Produk --}}
                                                <img src="{{ asset('assets/images/' . $item['image_path']) }}"
                                                    alt="{{ $item['name'] }}"
                                                    class="w-12 h-12 aspect-square object-cover rounded bg-gray-800">

                                                {{-- Nama Produk --}}
                                                <span class="text-base font-bold">
                                                    {{ $item['name'] }}
                                                </span>
                                            </div>
                                        </td>

                                        {{-- Harga --}}
                                        <td class="py-4 text-green-400 text-sm font-bold">
                                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                                        </td>

                                        {{-- Jumlah --}}
                                        <td class="py-4">
                                            <form action="{{ route('cart.update', $id) }}" method="POST"
                                                class="flex items-center gap-3">
                                                @csrf

                                                {{-- Tombol Kurang (-) --}}
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] - 1 }}"
                                                    class="w-8 h-8 flex items-center justify-center bg-gray-800 hover:bg-gray-700 text-white rounded-full font-bold transition">
                                                    -
                                                </button>

                                                {{-- Angka Jumlah --}}
                                                <span class="text-base font-bold w-6 text-center">
                                                    {{ $item['quantity'] }}
                                                </span>

                                                {{-- Tombol Tambah (+) --}}
                                                <button type="submit" name="quantity" value="{{ $item['quantity'] + 1 }}"
                                                    class="w-8 h-8 flex items-center justify-center bg-gray-800 hover:bg-gray-700 text-white rounded-full font-bold transition">
                                                    +
                                                </button>
                                            </form>
                                        </td>

                                        {{-- Total Harga --}}
                                        <td class="py-4 text-green-400 text-sm font-bold">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </td>

                                        {{-- Aksi Hapus --}}
                                        <td class="py-4 text-center">
                                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                @csrf
                                                <button type="submit"
                                                    class="bg-red-600 hover:bg-red-800 border border-red-800 rounded-full px-4 py-2 text-sm font-bold">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    {{-- Bawah --}}
                    <div
                        class="mt-8 flex flex-col sm:flex-row justify-between items-center gap-4 border-t border-gray-800 pt-6">
                        <div class="text-xl font-bold">
                            Total Belanja:
                            <span class="text-green-500">
                                Rp {{ number_format($totalSemua, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Tombol Beli --}}
                        <a href="{{ route('checkout.index') }}"
                            class="bg-green-600 text-white font-bold px-6 py-3 rounded text-sm hover:bg-green-700">
                            Beli
                        </a>
                    </div>
                </div>
            @endif

        </div>
    </section>
@endsection
