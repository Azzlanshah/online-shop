@extends('layouts.main')

@section('content')

    <section class="py-20 border-b border-gray-800">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h1 class="text-4xl md:text-6xl font-bold mb-4">Hubungi Kami</h1>
            <p class="text-gray-400">Mari bertumbuh bersama.</p>
        </div>
    </section>

    <section class="py-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 lg:gap-20">
                
                <div>
                    <h2 class="text-2xl font-bold mb-4">Terhubung dengan Kami</h2>
                    <p class="text-gray-400 mb-8 max-w-md">
                        Ada pertanyaan seputar produk kurasi kami atau ingin bekerja sama? Hubungi kami lewat email atau media sosial di bawah ini.
                    </p>
                    
                    <div class="flex flex-col gap-5">
                        <a href="mailto:lotusid.69@gmail.com" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors w-fit">
                            <div class="bg-gray-900 p-3 rounded-full border border-gray-800 flex items-center justify-center">
                                <img src="{{ asset('assets/icons/mail.svg') }}" alt="Email" class="w-6 h-6 brightness-0 invert">
                            </div>
                            <span class="font-bold text-lg">lotusid.69@gmail.com</span>
                        </a>
                        
                        <a href="https://www.instagram.com/lotusid.69" target="_blank" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors w-fit">
                            <div class="bg-gray-900 p-3 rounded-full border border-gray-800 flex items-center justify-center">
                                <img src="{{ asset('assets/icons/instagram.svg') }}" alt="Instagram" class="w-6 h-6 brightness-0 invert">
                            </div>
                            <span class="font-bold text-lg">@lotusid.69</span>
                        </a>

                        <a href="https://www.tiktok.com/@lotusid.69" target="_blank" class="flex items-center gap-4 text-gray-400 hover:text-white transition-colors w-fit">
                            <div class="bg-gray-900 p-3 rounded-full border border-gray-800 flex items-center justify-center">
                                <img src="{{ asset('assets/icons/tiktok.svg') }}" alt="TikTok" class="w-6 h-6 brightness-0 invert">
                            </div>
                            <span class="font-bold text-lg">@lotusid.69</span>
                        </a>
                    </div>
                </div>

                <div class="border border-gray-800 p-6 md:p-8 rounded-xl bg-gray-900/50">
                    @if(session('success-message'))
                        <div class="bg-green-900 border border-green-700 text-green-200 p-4 rounded-lg mb-6">
                            {{ session('success-message') }}
                        </div>
                    @endif

                    <form action="{{ route('contact.send') }}" method="POST">
                        @csrf
                        <div class="mb-5">
                            <label class="block mb-2 font-medium">Nama Lengkap</label>
                            <input type="text" name="name" required class="w-full bg-black border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-gray-400">
                        </div>
                        <div class="mb-5">
                            <label class="block mb-2 font-medium">Email</label>
                            <input type="email" name="email" required class="w-full bg-black border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-gray-400">
                        </div>
                        <div class="mb-5">
                            <label class="block mb-2 font-medium">Pesan</label>
                            <textarea name="message" rows="5" required class="w-full bg-black border border-gray-700 p-3 rounded-lg text-white focus:outline-none focus:border-gray-400"></textarea>
                        </div>
                        <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-lg hover:bg-gray-300 transition-colors">
                            Kirim Pesan
                        </button>
                    </form>
                </div>

            </div>
        </div>
    </section>

@endsection