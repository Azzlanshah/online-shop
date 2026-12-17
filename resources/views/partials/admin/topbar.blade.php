<div class="bg-dark border-b grid grid-cols-8 h-12">
    <div class="col-span-7">
        {{-- Search bar (belum berfungsi) --}}
        <div class="relative w-full max-w-md h-10 mx-auto">
            <span class="absolute inset-y-0 left-0 flex items-center pl-3">
                <img src="{{ asset('assets/icons/search.svg') }}" alt="" class="brightness-0 ">
            </span>

            <input type="search" name="q" placeholder="Cari produk..." autocomplete="off"
                class="w-full h-10 mt-1 pl-10 pr-4 py-2.5 rounded-xl border border-gray-300
               bg-white text-gray-800 placeholder-gray-400
               focus:outline-none focus:ring-2 focus:ring-indigo-500
               focus:border-indigo-500 transition">
        </div>
    </div>
    <div class="col-span-1 flex items-center gap-2">
        <div>
            <img src="{{ asset('assets/icons/notifications.svg') }}" alt="" class="brightness-0 invert">
        </div>
        <div>
            <a href="{{ route('admin.settings') }}">
                <img src="{{ asset('assets/icons/account_circle.svg') }}" alt="" class="brightness-0 invert">
            </a>
        </div>
    </div>
</div>
