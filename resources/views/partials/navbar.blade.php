<nav class="bg-black text-white sticky top-0 z-50 border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">

        {{-- LOGO --}}
        <div class="flex items-center gap-2">
            <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo Lotus" class="h-8 w-auto">
            <a href="/" class="text-xl font-bold uppercase tracking-widest">Lotus</a>
        </div>

        {{-- TENGAH (LAYAR NON HP) --}}
        <div class="flex space-x-8 items-center">
            <div class="relative hover:text-gray-400 cursor-pointer"
                onmouseover="document.getElementById('pillarsDropdown').classList.toggle('hidden')">
                <a href="/product">Product</a>
                <button type="button" onclick="document.getElementById('pillarsDropdown').classList.toggle('hidden')">
                    ▾
                </button>

                <div id="pillarsDropdown"
                    class="hidden absolute top-full left-0 w-64 bg-black border border-gray-800 rounded-lg shadow-xl p-3 space-y-3 z-50">
                    <a href="/product/pillar/health" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #0F6B4C;">Health</a>
                    <a href="/product/pillar/finance" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #B8860B;">Finance</a>
                    <a href="/product/pillar/knowledge" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #16325C;">Knowledge</a>
                    <a href="/product/pillar/relationships"
                        class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #7A2340;">Relationships</a>
                    <a href="/product/pillar/career" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #10182B;">Career</a>
                    <a href="/product/pillar/mindset" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #4B2E6E;">Mindset</a>
                    <a href="/product/pillar/lifestyle" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #1F5C57;">Lifestyle</a>
                    <a href="/product/pillar/purpose" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #204D34;">Purpose</a>
                    <a href="/product/pillar/home" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #3A3F47;">Home</a>
                    <a href="/product/pillar/style" class="block p-2 text-sm text-white rounded hover:opacity-80"
                        style="background-color: #5A2A52;">Style</a>
                </div>
            </div>

            <a href="/about-us" class="hover:text-gray-400">About Us</a>
            <a href="/contact" class="hover:text-gray-400">Contact</a>
        </div>

        {{-- KANAN --}}
        <div class="flex items-center space-x-4">
            @php
                $cart = session()->get('cart', []);
                $totalItem = 0;

                foreach ($cart as $item) {
                    $totalItem += $item['quantity'];
                }
            @endphp

            <a href="{{ route('cart.index') }}" class="relative flex items-center">

                {{-- Ikon/tombol Keranjang --}}
                <img src="{{ asset('assets/icons/cart-stroke-round.svg') }}" alt="Keranjang"
                    class="w-6 h-6 brightness-0 invert">

                <!-- Jumlah item di keranjang -->
                <span id="cart-count"
                    class="absolute -top-2 -right-2 text-black text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                    {{ $totalItem }}
                </span>
            </a>

            <div>
                <a href="/login">
                    <img src="{{ asset('assets/icons/login.svg') }}" alt="Login" class="w-6 h-6 brightness-0 invert">
                </a>
            </div>

            {{-- Ikon/tombol menu pada layar hp --}}
            <button id="toggler" onclick="document.getElementById('toggler-items').classList.toggle('hidden')"
                class="block md:hidden">
                <img src="{{ asset('assets/icons/menu.svg') }}" alt="Menu" class="w-6 h-6 brightness-0 invert">
            </button>

            {{-- <div class="relative">
                <div id="toggler-items"
                    class="hidden absolute top-7 right-5 w-40 bg-dark border border-gray-800 rounded-lg shadow-xl z-50">
                    <a href="/logout" class="block space-x-2 p-2">
                        <img src="{{ asset('assets/icons/logout.svg') }}" alt="Login"
                            class="w-6 h-6 brightness-0 invert inline-block">
                        <p class="inline-block">Logout</p>
                    </a>
                    <a href="/logout" class="block space-x-2 p-2">
                        <img src="{{ asset('assets/icons/logout.svg') }}" alt="Login"
                            class="w-6 h-6 brightness-0 invert inline-block">
                        <p class="inline-block">Logout</p>
                    </a>
                    <p class="border-t border-gray-800 m-0 p-0"></p>
                    <a href="/logout" class="block space-x-2 p-2">
                        <img src="{{ asset('assets/icons/menu.svg') }}" alt="Login"
                            class="w-6 h-6 brightness-0 invert inline-block">
                        <p class="inline-block">Dashboard</p>
                    </a>
                </div>
            </div> --}}

            <!-- DROPDOWN -->
            <div class="relative inline-block text-left" id="dropdown-wrapper">

                <!-- Trigger Button -->
                <button type="button" id="dropdown-button" class="shadow-sm hover:bg-gray-800" aria-expanded="false"
                    aria-haspopup="true">
                    <img src="{{ asset('assets/icons/account_circle.svg') }}" alt=""
                        class="w-6 h-6 brightness-0 invert">
                </button>

                <!-- Dropdown Menu -->
                <div id="dropdown-menu"
                    class="hidden absolute right-0 z-10 mt-2 w-56 origin-top-right rounded-md shadow-lg ring-1 ring-white focus:outline-none"
                    role="menu">
                    <div class="py-1" role="none">
                        @if (auth()->check() && auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}"
                                class="block px-4 py-2 space-x-4 text-sm hover:bg-gray-800" role="menuitem">
                                <img src="{{ asset('assets/icons/square-dashboard-stroke-round.svg') }}" alt="Login"
                                    class="w-6 h-6 brightness-0 invert inline-block">
                                <p class="inline-block">Dashboard Admin</p>
                            </a>
                        @else
                            <a href="{{ route('user.dashboard') }}"
                                class="block px-4 py-2 space-x-4 text-sm hover:bg-gray-800" role="menuitem">
                                <img src="{{ asset('assets/icons/square-dashboard-stroke-round.svg') }}" alt="Login"
                                    class="w-6 h-6 brightness-0 invert inline-block">
                                <p class="inline-block">My Dashboard</p>
                            </a>
                        @endif
                        <a href="#" class="block px-4 py-2 space-x-4 text-sm hover:bg-gray-800" role="menuitem">
                            <img src="{{ asset('assets/icons/logout.svg') }}" alt="Login"
                                class="w-6 h-6 brightness-0 invert inline-block">
                            <p class="inline-block">Logout</p>
                        </a>
                        <a href="#" class="block px-4 py-2 space-x-4 text-sm hover:bg-gray-800"
                            role="menuitem">
                            <img src="{{ asset('assets/icons/logout.svg') }}" alt="Login"
                                class="w-6 h-6 brightness-0 invert inline-block">
                            <p class="inline-block">Logout</p>
                        </a>

                        <!-- Divider -->
                        <div class="my-1 h-px bg-gray-200"></div>

                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="block w-full px-4 py-2 space-x-4 text-left text-sm hover:bg-gray-800"
                                role="menuitem">
                                <img src="{{ asset('assets/icons/logout.svg') }}" alt="Login"
                                    class="w-6 h-6 brightness-0 invert inline-block">
                                <p class="inline-block">Logout</p>
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</nav>

<script>
    const btn = document.getElementById('dropdown-button');
    const menu = document.getElementById('dropdown-menu');
    const wrapper = document.getElementById('dropdown-wrapper');

    btn.addEventListener('click', (e) => {
        e.stopPropagation();
        const isOpen = !menu.classList.contains('hidden');
        menu.classList.toggle('hidden');
        btn.setAttribute('aria-expanded', String(!isOpen));
    });

    // Klik di luar → tutup
    document.addEventListener('click', (e) => {
        if (!wrapper.contains(e.target)) {
            menu.classList.add('hidden');
            btn.setAttribute('aria-expanded', 'false');
        }
    });

    window.addEventListener('cart-updated', function(event) {
        const cartCount = document.getElementById('cart-count');

        if (cartCount) {
            cartCount.textContent = event.detail.cartCount;
        }
    });
</script>
