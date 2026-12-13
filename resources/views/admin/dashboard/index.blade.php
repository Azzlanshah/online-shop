@extends('layouts.admin')

@section('content')
    <div class="my-2">
        <h1>Ini halaman home</h1>
    </div>

    <div class="my-6 grid grid-cols-4 space-x-2">
        <div class="col-span-1 border rounded-lg">
            <h2>Pendapatan</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
        <div class="col-span-1 border rounded-lg">
            <h2>Pesanan</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
        <div class="col-span-1 border rounded-lg">
            <h2>Produk</h2>
            <p>Isi</p>
            <span>Lainnya</span>
        </div>
        <div class="col-span-1 border rounded-lg">
            <h2>User Baru</h2>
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
                        <th colspan="2" class="border border-2 border-teal-600">Stok Menipis (3)</th>
                    </tr>
                    <tr>
                        <th class="border border-2 border-teal-600">Product Name</th>
                        <th class="border border-2 border-teal-600">Sisa</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">7</td>
                    </tr>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">7</td>
                    </tr>
                    <tr>
                        <td class="border border-2 border-teal-600">Isi</td>
                        <td class="border border-2 border-teal-600">7</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
@endsection
