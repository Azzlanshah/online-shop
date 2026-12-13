@extends('layouts.admin')

@section('content')
    <h1 class="m-4">Daftar Pesanan</h1>

    <table class="border-collapse border border-teal-400">
        <thead>
            <tr>
                <th class="border border-teal-400">Order ID</th>
                <th class="border border-teal-400">Tanggal</th>
                <th class="border border-teal-400">Customer</th>
                <th class="border border-teal-400">Total</th>
                <th class="border border-teal-400">Status</th>
            </tr>
        </thead>
        <tbody>
            <tr onclick="window.location='/admin/dashboard/orders/detail'">
                <td class="border border-teal-400">1</td>
                <td class="border border-teal-400">05-12-2026</td>
                <td class="border border-teal-400">Andi</td>
                <td class="border border-teal-400">Rp900.000</td>
                <td class="border border-teal-400">Dikirim</td>
            </tr>
            <tr onclick="window.location='/admin/dashboard/orders/detail'">
                <td class="border border-teal-400">2</td>
                <td class="border border-teal-400">07-12-2026</td>
                <td class="border border-teal-400">Budi</td>
                <td class="border border-teal-400">Rp900.000</td>
                <td class="border border-teal-400">Proses</td>
            </tr>
        </tbody>
    </table>
@endsection
