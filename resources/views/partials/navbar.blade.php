<nav class="bg-black text-white sticky top-0 z-50 border-b border-gray-800">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-3 flex justify-between items-center">

        {{-- LOGO --}}
        <div class="flex items-center gap-2">
            <img src="{{ asset('assets/logo/logo.png') }}" alt="Logo Lotus" class="h-8 w-auto">
            <a href="/" class="text-xl font-bold uppercase tracking-widest">Lotus</a>
        </div>

        {{-- TENGAH (LAYAR NON HP) --}}
        <div class="hidden md:flex space-x-8 items-center">
            <div class="relative group py-2">
                <a href="/product" class="hover:text-gray-400 cursor-pointer">Product ▾</a>

                <div
                    class="absolute top-full left-0 w-64 bg-black border border-gray-800 rounded-lg shadow-xl hidden group-hover:grid grid-cols-2 gap-2 p-3 z-50">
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

            <a href="/cart" class="relative flex items-center">

                {{-- Ikon/tombol Keranjang --}}
                <img src="{{ asset('assets/icons/shopping_cart.svg') }}" alt="Keranjang"
                    class="w-6 h-6 brightness-0 invert">

                <!-- Jumlah item di keranjang -->
                <span id="cart-count"
                    class="absolute -top-2 -right-2 bg-white text-black text-[10px] font-bold px-1.5 py-0.5 rounded-full">
                    {{ $totalItem }}
                </span>
            </a>

            {{-- Ikon/tombol menu pada layar hp --}}
            <button id="tombol-menu" class="md:hidden block">
                <img src="{{ asset('assets/icons/menu.svg') }}" alt="Menu" class="w-6 h-6 brightness-0 invert">
            </button>

            <div>
                <a href="/login">
                    <img src="{{ asset('assets/icons/login.svg') }}" alt="Login" class="w-6 h-6 brightness-0 invert">
                </a>
            </div>
        </div>
    </div>

    {{-- TENGAH (LAYAR HP) --}}
    <div id="menu-hp" class="hidden md:hidden bg-black border-t border-gray-800 text-center py-4 px-4 space-y-2">
        <div class="text-gray-500 text-sm uppercase tracking-widest pt-2 pb-2">Product</div>

        <a href="/product/pillar/health" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #0F6B4C;">Health</a>
        <a href="/product/pillar/finance" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #B8860B;">Finance</a>
        <a href="/product/pillar/knowledge" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #16325C;">Knowledge</a>
        <a href="/product/pillar/relationships" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #7A2340;">Relationships</a>
        <a href="/product/pillar/career" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #10182B;">Career</a>
        <a href="/product/pillar/mindset" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #4B2E6E;">Mindset</a>
        <a href="/product/pillar/lifestyle" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #1F5C57;">Lifestyle</a>
        <a href="/product/pillar/purpose" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #204D34;">Purpose</a>
        <a href="/product/pillar/home" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #3A3F47;">Home</a>
        <a href="/product/pillar/style" class="block py-2 text-white rounded hover:opacity-80"
            style="background-color: #5A2A52;">Style</a>

        <div class="border-t border-gray-800 my-4"></div>

        <a href="/about-us" class="block py-2 hover:text-gray-400">About Us</a>
        <a href="/contact" class="block py-2 hover:text-gray-400">Contact</a>
    </div>
</nav>

<script>
    const tombol = document.getElementById('tombol-menu');
    const menu = document.getElementById('menu-hp');
    tombol.addEventListener('click', function() {
        menu.classList.toggle('hidden');
    });

    window.addEventListener('cart-updated', function(event) {
        const cartCount = document.getElementById('cart-count');

        if (cartCount) {
            cartCount.textContent = event.detail.cartCount;
        }
    });
</script>
