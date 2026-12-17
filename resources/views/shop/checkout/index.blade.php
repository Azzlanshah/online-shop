{{-- @dd($cart) --}}

@extends('layouts.main', ['hideNavbar' => true, 'hideFooter' => true])

@section('content')
    <section class="py-12 min-h-screen">
        <form action="{{ route('checkout.store') }}" method="post">
            @csrf
            <div class="grid grid-cols-1 md:grid-cols-10 px-4 sm:px-6 lg:px-8 gap-6">

                {{-- KIRI --}}
                <div class="md:col-span-6 space-y-6">

                    {{-- INFORMASI KONTAK --}}
                    <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
                        <h2 class="text-xl font-semibold mb-5">Informasi Kontak</h2>
                        <div class="space-y-4">
                            <div>
                                <label for="name" class="block text-sm text-gray-300 mb-2">Nama Lengkap</label>
                                <input type="text" name="name" id="name" placeholder="Andi Budiman"
                                    class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">
                            </div>
                            <div>
                                <label for="email" class="block text-sm text-gray-300 mb-2">Email</label>
                                <input type="email" name="email" id="email" placeholder="andi@gmail.com"
                                    class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">
                            </div>
                            <div>
                                <label for="phone" class="block text-sm text-gray-300 mb-2">Nomor WhatsApp</label>
                                <input type="tel" name="phone" id="phone" placeholder="08xxxxxxxxxx"
                                    pattern="08[0-9]{8,11}" oninput="this.value = this.value.replace(/[^0-9]/g, '')"
                                    class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">
                            </div>
                        </div>
                    </div>

                    {{-- ALAMAT PENGIRIMAN --}}
                    <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
                        <h2 class="text-xl font-semibold mb-5">Alamat Pengiriman</h2>
                        <div class="space-y-4">
                            <div>
                                <label for="address" class="block text-sm text-gray-300 mb-2">Alamat Lengkap</label>
                                <textarea name="address" id="address" rows="2"
                                    placeholder="Jalan Gunung Leuser, Tanjung Marulak, Kecamatan Rambutan."
                                    class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200 resize-none"></textarea>
                            </div>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-2 space-y-4 md:space-y-0">
                                <div>
                                    <label for="city" class="block text-sm text-gray-300 mb-2">Kota</label>
                                    <input type="text" name="city" id="city" placeholder="Tebing Tinggi"
                                        class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">
                                </div>
                                <div>
                                    <label for="postal_code" class="block text-sm text-gray-300 mb-2">Kode Pos</label>
                                    <input type="text" name="postal_code" id="postal_code" placeholder="20616"
                                        class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- CATATAN PESANAN --}}
                    <div class="bg-gray-900 border border-gray-800 rounded-lg p-6">
                        <label for="notes" class="block text-xl font-semibold mb-5">Catatan Pesanan</label>
                        <textarea name="notes" id="notes" rows="8" placeholder="Catatan Pesanan (Opsional)"
                            class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200 resize-none"></textarea>
                    </div>
                </div>

                {{-- KANAN --}}
                <div class="md:col-span-4 h-fit bg-gray-900 border border-gray-800 rounded-lg p-6">
                    <h2 class="text-xl font-semibold mb-5">Ringkasan Pesanan</h2>
                    <div class="space-y-4">

                        {{-- PRODUK --}}
                        @php
                            $subtotal = 0;
                            $total = 0;
                        @endphp
                        @foreach ($cart as $id => $item)
                            @php
                                $subtotal += $item['price'] * $item['quantity'];
                                $total = $subtotal;
                            @endphp

                            <div class="flex">
                                <div class="mr-4">
                                    <img src="{{ asset('assets/images/' . $item['image_path']) }}" alt="{{ $item['name'] }}"
                                        class="rounded-lg w-32 h-32 aspect-square object-cover">
                                </div>
                                <div class="space-y-2">
                                    <h4 class="font-bold">{{ $item['name'] }}</h4>
                                    <div class="flex flex-wrap gap-2">
                                        @foreach ($item['pillars'] as $pillar)
                                            <p style="background-color: {{ $pillar['color'] }}"
                                                class="rounded-lg px-2 py-1 font-medium text-xs tracking-wide uppercase">
                                                {{ $pillar['name'] }}</p>
                                        @endforeach
                                    </div>
                                    <div class="flex gap-4">
                                        <p class="text-green-400 text-sm font-bold">
                                            Rp{{ number_format($item['price'], 0, ',', '.') }}
                                        </p>
                                        <p class="text-sm">Jumlah : {{ $item['quantity'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach

                        <div class="w-full border"></div>

                        {{-- SUB TOTAL --}}
                        <div class="flex justify-between">
                            <p class="text-sm">Sub Total</p>
                            <p class="text-green-400 font-bold">Rp{{ number_format($subtotal, 0, '.', ',') }}</p>
                        </div>

                        {{-- DISKON --}}
                        <div class="flex justify-between">
                            <p class="text-sm">Diskon</p>
                            <p class="text-green-400 text-sm font-bold">Rp 0</p>
                        </div>

                        <div class="w-full border"></div>

                        {{-- TOTAL --}}
                        <div class="flex justify-between">
                            <p class="text-lg">Total</p>
                            <p class="text-green-400 text-2xl font-bold">Rp{{ number_format($total, 0, '.', ',') }}</p>
                        </div>
                    </div>

                    <button
                        class="block w-full bg-green-600 hover:bg-green-700 text-center text-sm font-bold mt-8 px-6 py-3 rounded-full">
                        Lanjutkan
                    </button>
                </div>
            </div>

        </form>
    </section>
@endsection
