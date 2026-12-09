@extends('layouts.main')

@section('content')
    <div class="max-w-screen-xl m-0 sm:m-10 bg-black shadow sm:rounded-lg flex justify-center flex-1 overflow-hidden">
        {{-- Kiri/Gambar --}}
        <div class="flex-1 hidden lg:flex">
            <img src="{{ asset('assets/images/side-register.png') }}" alt="Register Illustration"
                class="w-full h-full object-cover">
        </div>
        {{-- Kanan/Form --}}
        <div class="lg:w-1/2 xl:w-5/12 p-6 sm:p-12 my-auto">
            <div>
                <img src="{{ asset('assets/logo/logo.png') }}" class="w-32 mx-auto">
            </div>
            <div class="mt-12 flex flex-col items-center">
                <h1 class="text-2xl xl:text-3xl font-extrabold">
                    Register
                </h1>
                <div class="w-full flex-1 mt-8">
                    <div class="mx-auto max-w-xs">
                        <form action="/register" method="POST">
                            @csrf
                            {{-- Name --}}
                            <input type="text" name="name" placeholder="Full Name" value="{{ old('name') }}"
                                autofocus required
                                class="w-full px-8 py-4 rounded-lg font-medium bg-gray-950 border border-gray-800 focus:border-gray-500 text-sm focus:outline-none @error('name') border-red-500 @enderror">
                            @error('name')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            {{-- Email --}}
                            <input type="email" name="email" placeholder="name@example.com" value="{{ old('email') }}"
                                required
                                class="w-full px-8 py-4 rounded-lg font-medium bg-gray-950 border border-gray-800 focus:border-gray-500 text-sm focus:outline-none mt-5 @error('email') border-red-500 @enderror">
                            @error('email')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            {{-- Password --}}
                            <input type="password" name="password" placeholder="Create a password" required
                                class="w-full px-8 py-4 rounded-lg font-medium bg-gray-950 border border-gray-800 text-sm focus:outline-none focus:border-gray-500 mt-5 @error('password') border-red-500 @enderror">
                            @error('password')
                                <p class="text-xs text-red-500">{{ $message }}</p>
                            @enderror
                            <button
                                class="mt-5 tracking-wide font-semibold bg-teal-500 text-gray-100 w-full py-4 rounded-lg hover:bg-teal-700 transition-all duration-300 ease-in-out flex items-center justify-center focus:shadow-outline focus:outline-none">
                                <svg class="w-6 h-6 -ml-2" fill="none" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M16 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2" />
                                    <circle cx="8.5" cy="7" r="4" />
                                    <path d="M20 8v6M23 11h-6" />
                                </svg>
                                <span class="ml-3">
                                    Register
                                </span>
                            </button>
                        </form>
                        <p class="mt-6 text-s text-gray-500 text-center">Already Registered?
                            <a href="/login" class="border-b border-gray-500 border-dotted text-teal-500">Login</a>
                        </p>
                        <p class="mt-6 text-xs text-gray-600 text-center">
                            I agree to abide by templatana's
                            <a href="#" class="border-b border-gray-500 border-dotted">
                                Terms of Service
                            </a>
                            and its
                            <a href="#" class="border-b border-gray-500 border-dotted">
                                Privacy Policy
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
