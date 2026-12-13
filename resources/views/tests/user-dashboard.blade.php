{{-- =====================================================================
     USER DASHBOARD / STOREFRONT — OmniStore
     ---------------------------------------------------------------------
     Semua data produk & pillar ada di <script> paling bawah (const DATA).
     Render dilakukan via JS (vanilla) setelah DOMContentLoaded.
     Blade hanya dipakai untuk struktur + asset() helper.

     Search bar tetap `readonly` — dekorasi UI.
===================================================================== --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>OmniStore — Semua Ada di Sini</title>
    {{-- Ganti dengan @vite(['resources/css/app.css']) bila sudah setup Vite --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-white text-gray-900 antialiased">

    {{-- =====================================================================
                        TOPBAR
    ===================================================================== --}}
    <header class="sticky top-0 z-30 bg-white/90 backdrop-blur border-b border-gray-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 h-16 flex items-center gap-3">

            {{-- Logo --}}
            <a href="#" class="flex items-center gap-2 shrink-0">
                <span class="grid place-items-center w-8 h-8 rounded-lg bg-indigo-600 text-white font-black">O</span>
                <span class="font-bold tracking-tight text-lg hidden sm:block">OmniStore</span>
            </a>

            {{-- SEARCH — readonly (dekorasi) --}}
            <label class="relative flex-1 max-w-2xl">
                <svg class="absolute left-4 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-400" fill="none"
                    stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" d="M21 21l-4.35-4.35M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Z" />
                </svg>
                <input type="text" readonly placeholder="Cari dari 10 pillar… (vitamin, buku, gadget, dll)"
                    class="w-full pl-11 pr-24 py-2.5 rounded-full bg-gray-100 border border-transparent text-sm placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/40 cursor-default">
                <span
                    class="absolute right-1.5 top-1/2 -translate-y-1/2 px-3 py-1.5 rounded-full bg-indigo-600 text-white text-xs font-semibold">Cari</span>
            </label>

            {{-- Aksi kanan --}}
            <div class="ml-auto flex items-center gap-1">
                <a href="#" class="p-2 rounded-full hover:bg-gray-100" aria-label="Wishlist">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20.8 4.6a5.5 5.5 0 0 0-7.8 0L12 5.6l-1-1a5.5 5.5 0 1 0-7.8 7.8l1 1L12 21l7.8-7.6 1-1a5.5 5.5 0 0 0 0-7.8Z" />
                    </svg>
                </a>
                <a href="#" class="relative p-2 rounded-full hover:bg-gray-100" aria-label="Keranjang">
                    <svg class="w-5 h-5 text-gray-600" fill="none" stroke="currentColor" stroke-width="1.8"
                        viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 4h2l2.4 11.2a2 2 0 0 0 2 1.6h7.8a2 2 0 0 0 2-1.6L21 8H6M10 21a1 1 0 1 0 0-2 1 1 0 0 0 0 2Zm8 0a1 1 0 1 0 0-2 1 1 0 0 0 0 2Z" />
                    </svg>
                    <span
                        class="absolute top-1 right-1 min-w-[16px] h-4 px-1 rounded-full bg-red-500 text-[10px] font-bold text-white grid place-items-center">2</span>
                </a>
                <a href="#"
                    class="hidden sm:flex items-center gap-2 pl-1 pr-3 py-1 rounded-full hover:bg-gray-100">
                    <span
                        class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-fuchsia-500 grid place-items-center text-sm font-bold text-white">G</span>
                    <span class="text-xs font-semibold">Halo, Guest</span>
                </a>
            </div>
        </div>

        {{-- Pillar strip — diisi JS --}}
        <div class="border-t border-gray-100">
            <div id="pillar-strip" class="max-w-7xl mx-auto px-4 sm:px-6 flex gap-1 overflow-x-auto py-2 text-sm"></div>
        </div>
    </header>

    <main class="max-w-7xl mx-auto px-4 sm:px-6 py-6 space-y-10">

        {{-- ============== HERO ============== --}}
        <section
            class="rounded-3xl overflow-hidden bg-gradient-to-br from-indigo-600 via-indigo-500 to-fuchsia-500 text-white">
            <div class="grid md:grid-cols-2 gap-6 p-8 sm:p-12 items-center">
                <div>
                    <p class="text-xs font-semibold tracking-widest uppercase text-indigo-200">Semua ada di sini</p>
                    <h1 class="mt-2 text-3xl sm:text-4xl font-black leading-tight">
                        Belanja dari 10 pillar dalam satu tempat.
                    </h1>
                    <p class="mt-3 text-sm text-indigo-100/90 max-w-md">
                        Dari kesehatan sampai entertainment — semua kebutuhan kamu, satu keranjang.
                    </p>
                    <div class="mt-5 flex gap-3">
                        <a href="#"
                            class="px-5 py-2.5 rounded-full bg-white text-indigo-600 text-sm font-semibold hover:bg-indigo-50">
                            Mulai belanja
                        </a>
                        <a href="#"
                            class="px-5 py-2.5 rounded-full bg-white/10 ring-1 ring-inset ring-white/30 text-sm font-semibold hover:bg-white/20">
                            Jelajahi pillar
                        </a>
                    </div>
                </div>
                <div class="hidden md:block">
                    <div class="rounded-2xl bg-white/10 ring-1 ring-inset ring-white/20 p-4 backdrop-blur">
                        <div class="aspect-[4/3] rounded-xl bg-white/10 grid place-items-center text-white/50 text-xs">
                            Featured image
                        </div>
                        <p class="mt-3 text-[10px] uppercase tracking-widest text-indigo-100/80">Pilihan editor</p>
                        <p class="text-sm font-semibold">Smart Home Starter Kit</p>
                        <p class="text-lg font-black">Rp1.299.000</p>
                    </div>
                </div>
            </div>
        </section>

        {{-- ============== TRENDING (grid) — diisi JS ============== --}}
        <section>
            <div class="flex items-end justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold">Lagi Trending 🔥</h2>
                    <p class="text-xs text-gray-500">Paling banyak dilihat minggu ini</p>
                </div>
                <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Lihat semua</a>
            </div>
            <div id="trending-grid" class="grid grid-cols-2 md:grid-cols-4 gap-4"></div>
        </section>

        {{-- ============== PILLAR GRID — diisi JS ============== --}}
        <section>
            <div class="mb-4">
                <h2 class="text-xl font-bold">Jelajahi 10 Pillar</h2>
                <p class="text-xs text-gray-500">Semua kategori besar toko kami</p>
            </div>
            <div id="pillar-grid" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3"></div>
        </section>

        {{-- ============== PROMO BANNER (statis) ============== --}}
        <section class="grid md:grid-cols-2 gap-4">
            <div class="rounded-2xl bg-emerald-50 border border-emerald-100 p-6">
                <p class="text-xs font-bold text-emerald-700 uppercase tracking-wider">Pillar Health</p>
                <h3 class="mt-1 text-lg font-bold text-emerald-900">Diskon 20% vitamin & suplemen</h3>
                <a href="#" class="mt-3 inline-block text-sm font-semibold text-emerald-700 hover:underline">
                    Ambil promo →
                </a>
            </div>
            <div class="rounded-2xl bg-amber-50 border border-amber-100 p-6">
                <p class="text-xs font-bold text-amber-700 uppercase tracking-wider">Pillar Knowledge</p>
                <h3 class="mt-1 text-lg font-bold text-amber-900">Buku & kursus, mulai Rp49.000</h3>
                <a href="#" class="mt-3 inline-block text-sm font-semibold text-amber-700 hover:underline">
                    Lihat katalog →
                </a>
            </div>
        </section>

        {{-- ============== BEST SELLER (list) — diisi JS ============== --}}
        <section>
            <div class="flex items-end justify-between mb-4">
                <div>
                    <h2 class="text-xl font-bold">Best Seller</h2>
                    <p class="text-xs text-gray-500">Produk paling laku di semua pillar</p>
                </div>
                <a href="#" class="text-sm font-semibold text-indigo-600 hover:text-indigo-500">Lihat semua</a>
            </div>
            <ul id="bestseller-list"
                class="divide-y divide-gray-100 border border-gray-200 rounded-2xl overflow-hidden"></ul>
        </section>
    </main>

    {{-- ============== FOOTER (statis) ============== --}}
    <footer class="border-t border-gray-200 mt-10">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 py-8 grid sm:grid-cols-2 md:grid-cols-4 gap-6 text-sm">
            <div>
                <div class="flex items-center gap-2">
                    <span
                        class="grid place-items-center w-8 h-8 rounded-lg bg-indigo-600 text-white font-black">O</span>
                    <span class="font-bold">OmniStore</span>
                </div>
                <p class="mt-2 text-xs text-gray-500">Semua ada di sini. 10 pillar, satu keranjang.</p>
            </div>
            <div>
                <p class="font-semibold mb-2">Pillar</p>
                <ul class="space-y-1 text-gray-500">
                    <li><a href="#" class="hover:text-gray-900">Health</a></li>
                    <li><a href="#" class="hover:text-gray-900">Finance</a></li>
                    <li><a href="#" class="hover:text-gray-900">Knowledge</a></li>
                    <li><a href="#" class="hover:text-gray-900">Technology</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold mb-2">Bantuan</p>
                <ul class="space-y-1 text-gray-500">
                    <li><a href="#" class="hover:text-gray-900">Cara Pesan</a></li>
                    <li><a href="#" class="hover:text-gray-900">Pengiriman</a></li>
                    <li><a href="#" class="hover:text-gray-900">Pengembalian</a></li>
                </ul>
            </div>
            <div>
                <p class="font-semibold mb-2">Newsletter</p>
                <p class="text-xs text-gray-500 mb-2">Dapatkan promo lintas pillar tiap minggu.</p>
                <div class="flex gap-1">
                    <input type="email" placeholder="email@kamu.com"
                        class="flex-1 px-3 py-1.5 rounded-lg border border-gray-200 text-xs
                              placeholder-gray-400 focus:outline-none focus:ring-2 focus:ring-indigo-500/40">
                    <button
                        class="px-3 py-1.5 rounded-lg bg-indigo-600 text-white text-xs font-semibold hover:bg-indigo-500">
                        OK
                    </button>
                </div>
            </div>
        </div>
        <div class="border-t border-gray-100">
            <p class="max-w-7xl mx-auto px-4 sm:px-6 py-4 text-xs text-gray-400">
                © 2025 OmniStore. Search bar & tombol aksi masih dekorasi UI.
            </p>
        </div>
    </footer>

    {{-- =====================================================================
            SCRIPT: DATA + RENDER
    ---------------------------------------------------------------------
        • Semua data produk & pillar ada di sini. Ini pengganti $pillarList,
        $trending, $bestSellers dari versi Blade sebelumnya.
        • Render via template literal → simple, tanpa framework.
        • Utility escapeHtml untuk cegah HTML injection saat data dinamis.
    ===================================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ================================================================
                1. DATA
            ================================================================ */

            /** 10 pillar — sumber tunggal untuk strip topbar & grid pillar. */
            const PILLARS = [{
                    name: 'Health',
                    emoji: '🩺',
                    tint: 'bg-emerald-100 text-emerald-700',
                    color: 'text-emerald-600',
                    count: 248
                },
                {
                    name: 'Finance',
                    emoji: '💰',
                    tint: 'bg-indigo-100 text-indigo-700',
                    color: 'text-indigo-600',
                    count: 132
                },
                {
                    name: 'Knowledge',
                    emoji: '📚',
                    tint: 'bg-violet-100 text-violet-700',
                    color: 'text-violet-600',
                    count: 356
                },
                {
                    name: 'Technology',
                    emoji: '💻',
                    tint: 'bg-sky-100 text-sky-700',
                    color: 'text-sky-600',
                    count: 421
                },
                {
                    name: 'Home & Living',
                    emoji: '🏠',
                    tint: 'bg-amber-100 text-amber-700',
                    color: 'text-amber-600',
                    count: 287
                },
                {
                    name: 'Beauty',
                    emoji: '💄',
                    tint: 'bg-pink-100 text-pink-700',
                    color: 'text-pink-600',
                    count: 194
                },
                {
                    name: 'Fashion',
                    emoji: '👗',
                    tint: 'bg-rose-100 text-rose-700',
                    color: 'text-rose-600',
                    count: 512
                },
                {
                    name: 'Food & Beverage',
                    emoji: '🍔',
                    tint: 'bg-orange-100 text-orange-700',
                    color: 'text-orange-600',
                    count: 233
                },
                {
                    name: 'Sports & Outdoors',
                    emoji: '🏀',
                    tint: 'bg-teal-100 text-teal-700',
                    color: 'text-teal-600',
                    count: 167
                },
                {
                    name: 'Entertainment',
                    emoji: '🎮',
                    tint: 'bg-fuchsia-100 text-fuchsia-700',
                    color: 'text-fuchsia-600',
                    count: 141
                },
            ];

            /** Helper cari pillar berdasarkan nama. */
            const pillarByName = (name) => PILLARS.find(p => p.name === name);

            /** Produk — kamu bisa tambah field (image, rating, dll) di sini. */
            const PRODUCTS = [
                // --- Trending ---
                {
                    id: 1,
                    name: 'Wireless Earbuds Pro',
                    pillar: 'Technology',
                    price: 799000,
                    oldPrice: 1099000,
                    badge: '-27%',
                    badgeClass: 'bg-red-500 text-white',
                    trending: true
                },
                {
                    id: 2,
                    name: 'Vitamin D3 1000IU',
                    pillar: 'Health',
                    price: 89000,
                    oldPrice: null,
                    badge: 'Baru',
                    badgeClass: 'bg-emerald-500 text-white',
                    trending: true
                },
                {
                    id: 3,
                    name: 'Atomic Habits (HC)',
                    pillar: 'Knowledge',
                    price: 129000,
                    oldPrice: 159000,
                    badge: '-19%',
                    badgeClass: 'bg-red-500 text-white',
                    trending: true
                },
                {
                    id: 4,
                    name: 'Smart Savings Planner',
                    pillar: 'Finance',
                    price: 75000,
                    oldPrice: null,
                    badge: 'Favorit',
                    badgeClass: 'bg-indigo-500 text-white',
                    trending: true
                },

                // --- Best Seller ---
                {
                    id: 5,
                    name: 'Yoga Mat Premium',
                    pillar: 'Health',
                    price: 249000,
                    sold: 1240,
                    bestSeller: true
                },
                {
                    id: 6,
                    name: 'Dompet Kulit Minimalis',
                    pillar: 'Fashion',
                    price: 179000,
                    sold: 987,
                    bestSeller: true
                },
                {
                    id: 7,
                    name: 'Kopi Arabika Gayo 250g',
                    pillar: 'Food & Beverage',
                    price: 95000,
                    sold: 864,
                    bestSeller: true
                },
                {
                    id: 8,
                    name: 'Buku Clean Code',
                    pillar: 'Knowledge',
                    price: 385000,
                    sold: 712,
                    bestSeller: true
                },
                {
                    id: 9,
                    name: 'Reusable Water Bottle',
                    pillar: 'Sports & Outdoors',
                    price: 129000,
                    sold: 654,
                    bestSeller: true
                },
            ];

            /* ================================================================
                2. UTIL
            ================================================================ */
            const escapeHtml = (s) => String(s ?? '')
                .replaceAll('&', '&amp;').replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;').replaceAll('"', '&quot;');

            /** Format angka → "Rp1.299.000" */
            const rupiah = (n) =>
                'Rp' + Number(n).toLocaleString('id-ID');

            /* ================================================================
                3. RENDER: Pillar strip (topbar)
            ================================================================ */
            const stripEl = document.getElementById('pillar-strip');
            stripEl.innerHTML = PILLARS.map(
                p => `
                    <a href="#" class="whitespace-nowrap px-3 py-1 rounded-full text-gray-600 hover:bg-gray-100">
                        ${p.emoji} ${escapeHtml(p.name)}
                    </a>
                `).join('');

            /* ================================================================
                4. RENDER: Pillar grid
            ================================================================ */
            const pillarGridEl = document.getElementById('pillar-grid');
            pillarGridEl.innerHTML = PILLARS.map(
                p => `
                    <a href="#" class="rounded-2xl border border-gray-200 p-4 hover:border-indigo-300 hover:bg-indigo-50/50 transition">
                        <span class="grid place-items-center w-10 h-10 rounded-xl ${p.tint} text-xl">
                            ${p.emoji}
                        </span>
                        <p class="mt-3 text-sm font-semibold">${escapeHtml(p.name)}</p>
                        <p class="text-[11px] text-gray-500">${p.count} produk</p>
                    </a>
                `).join('');

            /* ================================================================
                5. RENDER: Trending grid
            ================================================================ */
            const trendingEl = document.getElementById('trending-grid');
            trendingEl.innerHTML = PRODUCTS
                .filter(p => p.trending)
                .map(p => {
                    const pillar = pillarByName(p.pillar) || {};
                    const pillarColor = pillar.color || 'text-gray-500';
                    return `
                        <a href="#" class="group rounded-2xl border border-gray-200 overflow-hidden hover:shadow-lg hover:-translate-y-0.5 transition">
                            <div class="relative aspect-square bg-gray-100 grid place-items-center text-gray-400 text-xs">
                                IMG
                                <span class="absolute top-2 left-2 px-2 py-0.5 rounded-full text-[10px] font-bold ${p.badgeClass || 'bg-gray-500 text-white'}">
                                    ${escapeHtml(p.badge || '')}
                                </span>
                            </div>
                            <div class="p-3">
                                <p class="text-[11px] font-semibold ${pillarColor}">${escapeHtml(p.pillar)}</p>
                                <p class="mt-1 text-sm font-medium truncate">${escapeHtml(p.name)}</p>
                                <div class="mt-1 flex items-baseline gap-1.5">
                                    <span class="text-sm font-bold">${rupiah(p.price)}</span>
                                    ${p.oldPrice ? `<span class="text-xs text-gray-400 line-through">${rupiah(p.oldPrice)}</span>` : ''}
                                </div>
                            </div>
                        </a>
                        `;
                }).join('');

            /* ================================================================
                6. RENDER: Best seller list
            ================================================================ */
            const bestsellerEl = document.getElementById('bestseller-list');
            bestsellerEl.innerHTML = PRODUCTS
                .filter(p => p.bestSeller)
                .sort((a, b) => b.sold - a.sold)
                .map((p, i) => `
                    <li>
                        <a href="#" class="flex items-center gap-4 p-3 hover:bg-gray-50 transition">
                            <span class="w-6 text-center text-sm font-bold text-gray-400">${i + 1}</span>
                            <span class="w-14 h-14 rounded-lg bg-gray-100 grid place-items-center text-gray-400 text-[10px]">
                                IMG
                            </span>
                            <div class="min-w-0 flex-1">
                                <p class="text-sm font-medium truncate">${escapeHtml(p.name)}</p>
                                <p class="text-[11px] text-gray-500">
                                    ${escapeHtml(p.pillar)} · ${Number(p.sold).toLocaleString('id-ID')} terjual
                                </p>
                            </div>
                            <span class="text-sm font-bold whitespace-nowrap">${rupiah(p.price)}</span>
                        </a>
                    </li>
                `).join('');
        });
    </script>

</body>

</html>
