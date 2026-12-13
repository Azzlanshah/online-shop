@extends('layouts.user')

@section('content')
    <h1>Pengaturan Akun</h1>

    <div class="m-4 bg-teal-500 grid grid-rows-4">
        <div class="row-span-1 grid grid-cols-3">
            <div class="col-span-1">Nama Lengkap</div>
            <div class="col-span-1">:</div>
            <div class="col-span-1">Lorem, ipsum dolor.</div>
        </div>
        <div class="row-span-1 grid grid-cols-3">
            <div class="col-span-1">Email</div>
            <div class="col-span-1">:</div>
            <div class="col-span-1">Lorem, ipsum dolor.</div>
        </div>
        <div class="row-span-1 grid grid-cols-3">
            <div class="col-span-1">Password</div>
            <div class="col-span-1">:</div>
            <div class="col-span-1">Lorem, ipsum dolor.</div>
        </div>
        <div class="row-span-1">Simpan Perubahan</div>
    </div>

    <div class="bg-indigo-500 m-4 p-4 space-y-4">
        <h2>Alamat</h2>
        <div class="bg-red-500">
            <h3>Alamat Utama</h3>
            <textarea rows="2" class="resize-none">
                Alamat Anda
            </textarea>
            <div>Ubah Alamat</div>
        </div>
        <div class="bg-red-500">
            <h3>Alamat Kantor</h3>
            <textarea rows="2" class="resize-none">
                Alamat Anda
            </textarea>
            <div>Ubah Alamat</div>
        </div>
        <div class="bg-red-500">
            <h3>Alamat Cadangan</h3>
            <textarea rows="2" class="resize-none">
                Alamat Anda
            </textarea>
            <div>Ubah Alamat</div>
        </div>
    </div>
@endsection
