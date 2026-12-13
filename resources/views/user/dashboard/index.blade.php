@extends('layouts.user')

@section('content')
    <div class="my-2">
        <h1>Ini halaman home</h1>
    </div>

    <div class="my-6 grid grid-cols-4 space-x-2">
        <div class="col-span-1 border rounded-lg">
            <h2>Total Pesanan</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
        <div class="col-span-1 border rounded-lg">
            <h2>Sedang dikirim</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
        <div class="col-span-1 border rounded-lg">
            <h2>Wishlist</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
        <div class="col-span-1 border rounded-lg">
            <h2>Voucher</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
    </div>

    <div class="my-6 grid grid-cols-3 space-x-2">
        <div class="col-span-2">
            <table class="w-full border-collapse border border-2 border-teal-700">
                <thead>
                    <tr>
                        <th colspan="4" class="border border-2 border-teal-600">PESANAN TERBARU</th>
                    </tr>
                    <tr>
                        <th class="border border-2 border-teal-600">Judul</th>
                        <th class="border border-2 border-teal-600">Judul</th>
                        <th class="border border-2 border-teal-600">Judul</th>
                        <th class="border border-2 border-teal-600">Judul</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                    </tr>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                    </tr>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Isi</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <div class="col-span-1">
            <table class="w-full border-collapse border border-2 border-teal-700">
                <thead>
                    <tr>
                        <th colspan="2" class="border border-2 border-teal-600">Rekomendasi Untukmu</th>
                    </tr>
                    <tr>
                        <th class="border border-2 border-teal-600">Gambar</th>
                        <th class="border border-2 border-teal-600">Nama Produk</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Lorem, ipsum dolor.</td>
                    </tr>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Lorem, ipsum dolor.</td>
                    </tr>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">Lorem, ipsum dolor.</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
