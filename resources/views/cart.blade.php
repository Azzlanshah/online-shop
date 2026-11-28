@extends('layouts.main')

@section('content')
    <section class="py-12 bg-gray-950 min-h-screen text-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

            <h1 class="text-3xl font-bold mb-8 border-b border-gray-800 pb-4">
                Keranjang Belanja Toko Lotus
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
                    <a href="/product" class="bg-white text-black px-6 py-2 rounded font-bold text-sm hover:bg-gray-300">
                        Cari Produk
                    </a>
                </div>
            @else
                <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
                    {{-- Tabel keranjang --}}
                    <div class="overflow-x-auto">
                        <table class="w-full text-left border-collapse min-w-[700px]">
                            <thead>
                                <tr class="border-b border-gray-800 text-gray-400 text-sm">
                                    <th class="pb-3">Produk</th>
                                    <th class="pb-3">Harga</th>
                                    <th class="pb-3">Jumlah (Qty)</th>
                                    <th class="pb-3">Total</th>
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
                                        <td class="py-4">
                                            <div class="flex items-center gap-4">
                                                <img src="{{ asset('assets/images/' . $item['image']) }}"
                                                    alt="{{ $item['name'] }}"
                                                    class="w-12 h-12 object-cover rounded bg-gray-800">
                                                <span class="font-bold text-sm">
                                                    {{ $item['name'] }}
                                                </span>
                                            </div>
                                        </td>
                                        <td class="py-4 text-green-400 text-sm">
                                            Rp {{ number_format($item['price'], 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 text-sm font-bold">
                                            {{ $item['quantity'] }}x
                                        </td>
                                        <td class="py-4 text-green-400 text-sm font-bold">
                                            Rp {{ number_format($subtotal, 0, ',', '.') }}
                                        </td>
                                        <td class="py-4 text-center">
                                            <form action="{{ route('cart.remove', $id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="text-red-500 hover:underline text-xs">
                                                    Hapus
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                @endforeach

                            </tbody>
                        </table>
                    </div>

                    {{-- Total belanja --}}
                    <div
                        class="mt-8 flex flex-col sm:flex-row justify-between items-center gap-4 border-t border-gray-800 pt-6">
                        <div class="text-xl font-bold">
                            Total Belanja:
                            <span class="text-green-500">
                                Rp {{ number_format($totalSemua, 0, ',', '.') }}
                            </span>
                        </div>

                        {{-- Tombol Checkout --}}
                        <button class="bg-green-600 text-white font-bold px-6 py-3 rounded text-sm hover:bg-green-700">
                            Beli
                        </button>
                    </div>
                </div>
            @endif

        </div>
    </section>
@endsection
