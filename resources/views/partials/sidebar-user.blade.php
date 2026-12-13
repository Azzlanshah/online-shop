<div class="bg-dark border-r min-h-screen relative">
    <a href="/" class="h-12 flex items-center gap-2 px-4 mb-4">
        <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo Lotus" class="w-10 h-10">
        <span class="text-lg">Lotus</span>
    </a>
    {{-- <div class="space-y-4 px-4 pt-2"> --}}
    <div class="space-y-2 pt-2">
        <a href="{{ route('user.dashboard') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('user.dashboard'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('user/dashboard'),
        ])>
            <img src="{{ asset('assets/icons/home.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Home
            </p>
        </a>
        <a href="{{ route('user.orders') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('user/orders'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('user/orders'),
        ])>
            <img src="{{ asset('assets/icons/local_mall.svg') }}" alt="Icon Product"
                class="w-6 h-6 brightness-0 invert">
            <p>
                My Orders
            </p>
        </a>
        <a href="{{ route('user.wishlists') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('user/wishlists'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('user/wishlists'),
        ])>
            <img src="{{ asset('assets/icons/favorite.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Wishlist
            </p>
        </a>
        <a href="{{ route('user.settings') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('user/settings'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('user/settings'),
        ])>
            <img src="{{ asset('assets/icons/settings.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Pengaturan
            </p>
        </a>
    </div>
    <div class="absolute w-full px-4 py-2 bottom-0">
        <form action="{{ route('logout') }}" method="POST">
            @csrf
            <button class="flex gap-2">
                <img src="{{ asset('assets/icons/logout.svg') }}" alt="Logout" class="w-6 h-6 brightness-0 invert">
                <p class="">
                    Logout
                </p>
            </button>
        </form>
    </div>
</div>
