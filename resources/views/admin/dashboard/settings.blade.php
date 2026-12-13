@extends('layouts.admin')

@section('content')
    <h1 class="m-4">Pengaturan Toko</h1>

    <table class="m-4 border-collapse border border-teal-400">
        <tbody>
            <tr>
                <td class="border border-teal-400">Nama Admin</td>
                <td class="border border-teal-400">:</td>
                <td class="border border-teal-400">Admin Lotus</td>
            </tr>
            <tr>
                <td class="border border-teal-400">Email Admin</td>
                <td class="border border-teal-400">:</td>
                <td class="border border-teal-400">admin@lotus.com</td>
            </tr>
            <tr>
                <td class="border border-teal-400">Ganti Password</td>
                <td class="border border-teal-400">:</td>
                <td class="border border-teal-400">password</td>
            </tr>
        </tbody>
    </table>

    <div>
        <p>Simpan Perubahan</p>
    </div>
@endsection
