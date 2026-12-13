@extends('layouts.admin')

@section('content')
    <h1 class="m-4">Detail Pesanan [ID pesanan]</h1>

    <div class="m-4">
        <div class="flex gap-2">
            <p>Info Pembeli</p>
            <p>:</p>
            <p>Andi Budiman (andibudi@gmail.com)</p>
        </div>
        <div class="flex gap-2">
            <p>Alamat</p>
            <p>:</p>
            <p>Jl. Sudirman No. 123, Jakarta </p>
        </div>
    </div>

    <div class="m-4">
        <h2>Rincian Barang:</h2>
        <div>
            <table class="border-collapse border border-teal-400">
                <thead>
                    <tr>
                        <th class="border border-teal-400">No.</th>
                        <th class="border border-teal-400">Nama Product</th>
                        <th class="border border-teal-400">Jumlah</th>
                        <th class="border border-teal-400">Harga</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td class="border border-teal-400">1</td>
                        <td class="border border-teal-400">Smartwatch</td>
                        <td class="border border-teal-400">1</td>
                        <td class="border border-teal-400">Rp500.000</td>
                    </tr>
                    <tr>
                        <td class="border border-teal-400">2</td>
                        <td class="border border-teal-400">Sepatu Running</td>
                        <td class="border border-teal-400">1</td>
                        <td class="border border-teal-400">Rp1.500.00</td>
                    </tr>
                </tbody>
            </table>
        </div>
        <p class="mt-2">TOTAL: Rp2.000.000</p>
    </div>

    <div class="mt-8">
        <label for="">Ubah Status:</label>
        <select name="" id="">
            <option value="">Dikirim</option>
            <option value="">Selesai</option>
            <option value="">Batal</option>
        </select>
    </div>
@endsection
