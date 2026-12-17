@extends('layouts.admin')

@section('content')
    <h1 class="m-4">Edit Produk</h1>

    <div class="grid grid-cols-3 rounded-lg gap-4">
        {{-- Kiri --}}
        <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data"
            class="col-span-2 bg-gray-900 border border-gray-800 rounded-lg p-6 space-y-4">
            @csrf
            @method('PATCH')

            {{-- Nama Product --}}
            <div>
                <label for="name" class="block text-sm text-gray-300 mb-2">Nama</label>
                <input type="text" name="name" id="name" placeholder="Buku Atomic Habits"
                    value="{{ old('name', $product->name) }}"
                    class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">

                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Pillars dan Harga --}}
            <div class="flex justify-between">

                {{-- Pillars --}}
                <div>
                    <label class="block text-sm text-gray-300 mb-2">
                        Pillars
                        <span class="uppercase text-[0.7rem]">
                            (Bisa pilih lebih dari 1)
                        </span>
                    </label>

                    <div
                        class="pillar-list bg-gray-950 border border-gray-800 rounded-lg w-48 h-48 p-2 overflow-y-auto space-y-1">
                        @php
                            $selectedPillars = old('pillars', $product->pillars->pluck('id')->all());
                        @endphp

                        @foreach ($pillars as $pillar)
                            <label
                                class="flex items-center px-2 py-1 rounded cursor-pointer transition has-[:checked]:bg-white">
                                <input type="checkbox" name="pillars[]" value="{{ $pillar->id }}" class="sr-only"
                                    {{ in_array($pillar->id, $selectedPillars) ? 'checked' : '' }}>
                                <span class="font-bold uppercase text-sm" style="color: {{ $pillar->color }}">
                                    {{ $pillar->name }}
                                </span>
                            </label>
                        @endforeach
                    </div>

                    @error('pillars')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex flex-col gap-4">
                    {{-- Harga --}}
                    <div>
                        <label for="price" class="block text-sm text-gray-300 mb-2">Price</label>
                        <input type="number" name="price" id="price" placeholder="275000"
                            value="{{ old('price', $product->price) }}"
                            class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">

                        @error('price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- Stok --}}
                    <div>
                        <label for="stock" class="block text-sm text-gray-300 mb-2">Stock</label>
                        <input type="number" name="stock" id="stock" placeholder="20"
                            value="{{ old('stock', $product->stock) }}"
                            class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200">

                        @error('stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            {{-- Deskripsi --}}
            <div>
                <label for="description" class="block text-sm text-gray-300 mb-2">Description</label>
                <textarea name="description" id="description" rows="2"
                    placeholder="Pilihan produk terbaik untuk mendukung pertumbuhan Anda di berbagai aspek kehidupan."
                    class="w-full bg-gray-950 border border-gray-800 rounded-lg px-4 py-2 outline-none focus:border-gray-500 transition duration-200 resize-none">{{ old('description', $product->description) }}</textarea>

                @error('description')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- NEW --}}
            <div>
                <div class="flex justify-between">
                    <label for="is_active">Is Active:</label>
                    <div class="relative inline-block w-11 h-5">
                        <input type="hidden" name="is_active" value="0">
                        <input name="is_active" id="is_active" type="checkbox" value="1"
                            @if (old('is_active', $product->is_active)) checked @endif
                            class="peer appearance-none w-11 h-5 bg-slate-100 rounded-full checked:bg-green-600 cursor-pointer transition-colors duration-300" />
                        <label for="is_active"
                            class="absolute top-0 left-0 w-5 h-5 bg-white rounded-full border border-slate-300 shadow-sm transition-transform duration-300 peer-checked:translate-x-6 peer-checked:border-green-600 cursor-pointer">
                        </label>
                    </div>
                </div>
                <div class="flex justify-between">
                    <label for="is_trending">Is Trending:</label>
                    <div class="relative inline-block w-11 h-5">
                        <input type="hidden" name="is_trending" value="0">
                        <input name="is_trending" id="is_trending" type="checkbox" value="1"
                            @if (old('is_trending', $product->is_trending)) checked @endif
                            class="peer appearance-none w-11 h-5 bg-slate-100 rounded-full checked:bg-green-600 cursor-pointer transition-colors duration-300" />
                        <label for="is_trending"
                            class="absolute top-0 left-0 w-5 h-5 bg-white rounded-full border border-slate-300 shadow-sm transition-transform duration-300 peer-checked:translate-x-6 peer-checked:border-green-600 cursor-pointer">
                        </label>
                    </div>
                </div>
                <div class="flex justify-between">
                    <label for="is_best_seller">Is Best Seller:</label>
                    <div class="relative inline-block w-11 h-5">
                        <input type="hidden" name="is_best_seller" value="0">
                        <input name="is_best_seller" id="is_best_seller" type="checkbox" value="1"
                            @if (old('is_best_seller', $product->is_best_seller)) checked @endif
                            class="peer appearance-none w-11 h-5 bg-slate-100 rounded-full checked:bg-green-600 cursor-pointer transition-colors duration-300" />
                        <label for="is_best_seller"
                            class="absolute top-0 left-0 w-5 h-5 bg-white rounded-full border border-slate-300 shadow-sm transition-transform duration-300 peer-checked:translate-x-6 peer-checked:border-green-600 cursor-pointer">
                        </label>
                    </div>
                </div>
                <div class="flex justify-between">
                    <label for="is_featured">Is Featured:</label>
                    <div class="relative inline-block w-11 h-5">
                        <input type="hidden" name="is_featured" value="0">
                        <input name="is_featured" id="is_featured" type="checkbox" value="1"
                            @if (old('is_featured', $product->is_featured)) checked @endif
                            class="peer appearance-none w-11 h-5 bg-slate-100 rounded-full checked:bg-green-600 cursor-pointer transition-colors duration-300" />
                        <label for="is_featured"
                            class="absolute top-0 left-0 w-5 h-5 bg-white rounded-full border border-slate-300 shadow-sm transition-transform duration-300 peer-checked:translate-x-6 peer-checked:border-green-600 cursor-pointer">
                        </label>
                    </div>
                </div>
            </div>

            {{-- Upload Foto --}}
            <div>
                <label for="image_path" class="block text-sm text-gray-300 mb-2">Upload Foto Produk</label>

                {{-- Foto Lama --}}
                @if ($product->image_path)
                    <div class="mb-3">
                        <p class="text-sm text-gray-300 mb-2">Foto Saat Ini</p>

                        <img src="{{ asset('assets/images/' . $product->image_path) }}" alt="{{ $product->name }}"
                            class="w-32 h-32 object-cover rounded-lg">
                    </div>
                @endif

                {{-- Upload Foto Baru --}}
                <input type="file" name="image_path" id="image_path">

                @error('image_path')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            {{-- Batal dan Simpan Produk --}}
            <div class="flex justify-between">
                <div>
                    <a href="{{ route('admin.products.index') }}"
                        class="block w-full bg-red-600 hover:bg-red-700 text-center text-sm font-bold px-6 py-3 rounded-full">
                        Batal
                    </a>
                </div>
                <div class="flex justify-between">
                    <button type="submit"
                        class="block w-full bg-green-600 hover:bg-green-700 text-center text-sm font-bold px-6 py-3 rounded-full">
                        Edit Produk
                    </button>
                </div>
            </div>
        </form>

        {{-- Kanan --}}
        <div class="h-fit col-span-1 bg-gray-900 border border-gray-800 rounded-lg p-6 space-y-4">
            <a href="#">
                <div class="relative w-full rounded-lg aspect-square bg-gray-800">
                    <img src="{{ asset('assets/images/buku-atomic-habits.png') }}"
                        class="absolute inset-0 w-full h-full object-cover">
                </div>
                <div class="p-4">
                    <h3 class="font-bold text-sm text-white">Buku Atomic Habits</h3>
                    <div class="flex justify-between my-2">
                        <p class="font-bold text-green-500 text-sm mt-1">
                            Rp275.000
                        </p>
                        <p class="font-bold text-sm mt-1">
                            Stock: 20
                        </p>
                    </div>
                    <div class="flex flex-wrap gap-2 my-2">
                        <p class="bg-white px-2 py-1 w-fit rounded-full uppercase font-bold text-xs mt-1"
                            style="color: #16325C;">
                            Knowledge
                        </p>
                        <p class="bg-white px-2 py-1 w-fit rounded-full uppercase font-bold text-xs mt-1"
                            style="color: #4B2E6E;">
                            Mindset
                        </p>
                        <p class="bg-white px-2 py-1 w-fit rounded-full uppercase font-bold text-xs mt-1"
                            style="color: #204D34;">
                            Purpose
                        </p>
                        <p class="bg-white px-2 py-1 w-fit rounded-full uppercase font-bold text-xs mt-1"
                            style="color: #5A2A52;">
                            Style
                        </p>
                    </div>
                    <p class="font-bold text-xs text-white mt-1">
                        Pilihan produk terbaik untuk mendukung pertumbuhan Anda di berbagai aspek kehidupan.
                    </p>
                </div>
            </a>
        </div>

    </div>
@endsection
