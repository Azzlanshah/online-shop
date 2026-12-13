@extends('layouts.admin')

@section('content')
    <h1 class="m-4">Tambah Produk Baru</h1>

    <table class="border-collapse border border-teal-500">
        <tbody>
            <tr>
                <td class="border border-teal-500">Nama</td>
                <td class="border border-teal-500">:</td>
                <td class="border border-teal-500">
                    <input type="text">
                </td>
            </tr>
            <tr>
                <td class="border border-teal-500">Pillar</td>
                <td class="border border-teal-500">:</td>
                <td class="border border-teal-500">
                    <input type="text">
                </td>
            </tr>
            <tr>
                <td class="border border-teal-500">Harga</td>
                <td class="border border-teal-500">:</td>
                <td class="border border-teal-500">
                    <input type="text">
                </td>
            </tr>
            <tr>
                <td class="border border-teal-500">Deskripsi</td>
                <td class="border border-teal-500">:</td>
                <td class="border border-teal-500">
                    <input type="text">
                </td>
            </tr>
            <tr>
                <td class="border border-teal-500">Upload Foto</td>
                <td class="border border-teal-500">:</td>
                <td class="border border-teal-500">
                    <input type="text">
                </td>
            </tr>
            <tr>
                <td colspan="3" class="border border-teal-500">
                    <div class="flex justify-between">
                        <div>
                            <img src="" alt="">
                            <p>Batal</p>
                        </div>
                        <div>
                            <img src="" alt="">
                            <p>Simpan Produk</p>
                        </div>
                    </div>
                </td>
            </tr>
        </tbody>
    </table>
@endsection
