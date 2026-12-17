<div class="bg-dark border-r min-h-screen relative">
    <a href="/" class="h-12 flex items-center gap-2 px-4 mb-4">
        <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo Lotus" class="w-10 h-10">
        <span class="text-lg">Lotus</span>
    </a>
    {{-- <div class="space-y-4 px-4 pt-2"> --}}
    <div class="space-y-2 pt-2">
        <a href="{{ route('admin.dashboard') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('admin.dashboard'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('admin.dashboard'),
        ])>
            <img src="{{ asset('assets/icons/home.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Home
            </p>
        </a>
        <a href="{{ route('admin.products.index') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('admin.products*'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('admin.products*'),
        ])>
            <img src="{{ asset('assets/icons/product.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Products
            </p>
        </a>
        <a href="{{ route('admin.pillars') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('admin.pillars*'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('admin.pillars*'),
        ])>
            <img src="{{ asset('assets/icons/category.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Pillars
            </p>
        </a>
        <a href="{{ route('admin.orders') }}" @class([
            'flex gap-2 p-4',
            'bg-teal-600 rounded-full' => request()->routeIs('admin.orders*'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('admin.orders*'),
        ])>
            <img src="{{ asset('assets/icons/receipt_long.svg') }}" alt="Icon Product"
                class="w-6 h-6 brightness-0 invert">
            <p>
                Orders
            </p>
        </a>
        <a href="{{ route('admin.customers') }}" @class([
            'flex gap-2 p-4',
            'bg-gray-900 rounded' => request()->routeIs('admin.customers'),
            'hover:bg-teal-600 rounded-full' => !request()->routeIs('admin.customers'),
        ])>
            <img src="{{ asset('assets/icons/groups.svg') }}" alt="Icon Product" class="w-6 h-6 brightness-0 invert">
            <p>
                Customers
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
