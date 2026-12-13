@extends('layouts.user')

@section('content')
    <h1>Pesanan Saya</h1>

    <div class="flex gap-3 m-4">
        <div>Semua</div>
        <div>Dikirim</div>
        <div>Selesai</div>
    </div>

    <div>
        <div class="flex">
            <div>
                <img src="{{ asset('assets/images/sepatu-running-pro.png') }}" alt="" class="w-36 h-36">
            </div>
            <div>
                <p>Nama Produk (Jumlah Produk)</p>
                <p>Total: Rp999.999</p>
                <div class="flex gap-4">
                    <h2>Status:</h2>
                    <div>
                        <img src="" alt="">
                        <p>Sedang Dikirim</p>
                    </div>
                    <div>
                        <img src="" alt="">
                        <p>Lacak Paket</p>
                    </div>
                    <div>
                        <img src="" alt="">
                        <p>Hubungi Penjual</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex">
            <div>
                <img src="{{ asset('assets/images/sepatu-running-pro.png') }}" alt="" class="w-36 h-36">
            </div>
            <div>
                <p>Nama Produk (Jumlah Produk)</p>
                <p>Total: Rp999.999</p>
                <div class="flex gap-4">
                    <div>
                        <img src="" alt="">
                        <p>Sedang Dikirim</p>
                    </div>
                    <div>
                        <img src="" alt="">
                        <p>Lacak Paket</p>
                    </div>
                    <div>
                        <img src="" alt="">
                        <p>Hubungi Penjual</p>
                    </div>
                </div>
            </div>
        </div>
        <div class="flex">
            <div>
                <img src="{{ asset('assets/images/sepatu-running-pro.png') }}" alt="" class="w-36 h-36">
            </div>
            <div>
                <p>Nama Produk (Jumlah Produk)</p>
                <p>Total: Rp999.999</p>
                <div class="flex gap-4">
                    <div>
                        <img src="" alt="">
                        <p>Selesai</p>
                    </div>
                    <div>
                        <img src="" alt="">
                        <p>Beli Lagi</p>
                    </div>
                    <div>
                        <img src="" alt="">
                        <p>Beri Ulasan</p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
