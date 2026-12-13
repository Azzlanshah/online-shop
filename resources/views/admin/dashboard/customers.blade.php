@extends('layouts.admin')

@section('content')
    <h1 class="m-4">Daftar Costumer</h1>

    <table class="border-collapse border border-teal-400">
        <thead>
            <tr>
                <th class="border border-teal-400">No.</th>
                <th class="border border-teal-400">Nama</th>
                <th class="border border-teal-400">Email</th>
                <th class="border border-teal-400">Total Product</th>
                <th class="border border-teal-400">Total Belanja</th>
                <th class="border border-teal-400">Aksi</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <td class="border border-teal-400">1</td>
                <td class="border border-teal-400">Andi Budiman</td>
                <td class="border border-teal-400">andibudi@gmail.com</td>
                <td class="border border-teal-400">10</td>
                <td class="border border-teal-400">Rp5.000.000</td>
                <td class="border border-teal-400">
                    <a href="">
                        <img src="{{ asset('assets/icons/visibility.svg') }}" alt="">
                    </a>
                </td>
            </tr>
            <tr>
                <td class="border border-teal-400">2</td>
                <td class="border border-teal-400">Budi Chan</td>
                <td class="border border-teal-400">budichan@gmail.com</td>
                <td class="border border-teal-400">2</td>
                <td class="border border-teal-400">Rp1.250.000</td>
                <td class="border border-teal-400">
                    <a href="">
                        <img src="{{ asset('assets/icons/visibility.svg') }}" alt="">
                    </a>
                </td>
            </tr>
        </tbody>
    </table>
@endsection
