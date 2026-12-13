{{-- =====================================================================
    ADMIN DASHBOARD — OmniStore
    ---------------------------------------------------------------------
    Pattern render = sama dengan user-dashboard:
    • Data (icons, nav, stats, sales, pillars, orders, lowStock) di <script>
    • Render via template literal + .map().join('')
    • Blade hanya untuk struktur HTML statis + placeholder id
    Search bar topbar sengaja `readonly` (dekorasi UI).
===================================================================== --}}
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin • OmniStore</title>
    {{-- Ganti dengan @vite(['resources/css/app.css']) bila sudah setup Vite --}}
    <script src="https://cdn.tailwindcss.com"></script>
</head>

<body class="bg-gray-950 text-gray-100 antialiased">

    <div class="flex min-h-screen">

        {{-- =================================================================
            SIDEBAR — <nav id="sidebar-nav"> diisi JS
        ================================================================== --}}
        <aside class="hidden lg:flex w-64 shrink-0 flex-col bg-gray-900 border-r border-gray-800 sticky top-0 h-screen">

            <a href="#" class="flex items-center gap-2 px-5 h-16 border-b border-gray-800 shrink-0">
                <span class="grid place-items-center w-8 h-8 rounded-lg bg-indigo-500 font-black text-white">O</span>
                <span class="font-semibold tracking-tight">
                    OmniStore <span class="text-xs font-normal text-gray-500">admin</span>
                </span>
            </a>

            {{-- Navigasi (diisi JS) --}}
            <nav id="sidebar-nav" class="flex-1 overflow-y-auto py-4 px-3 space-y-5"></nav>

            {{-- Card ringkasan pillar --}}
            <div class="p-4 shrink-0">
                <div class="rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-500 p-4">
                    <p class="text-sm font-semibold">10 Pillar aktif</p>
                    <p class="text-xs text-indigo-100/80 mt-1">Health, Finance, Knowledge, dll.</p>
                    <a href="#"
                        class="inline-block mt-3 text-xs font-semibold underline underline-offset-2">Kelola pillar →</a>
                </div>
            </div>
        </aside>

        {{-- =================================================================
            KOLOM UTAMA
        ================================================================== --}}
        <div class="flex-1 min-w-0 flex flex-col">

            {{-- ========== TOPBAR ========== --}}
            <header
                class="sticky top-0 z-20 h-16 bg-gray-950/80 backdrop-blur border-b border-gray-800 flex items-center gap-3 px-4 sm:px-6">
                <button class="lg:hidden p-2 rounded-lg hover:bg-gray-800" aria-label="Buka menu">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>

                {{-- SEARCH BAR — readonly --}}
                <label class="relative flex-1 max-w-md">
                    <svg class="absolute left-3 top-1/2 -translate-y-1/2 w-4 h-4 text-gray-500" fill="none"
                        stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" d="M21 21l-4.35-4.35M11 18a7 7 0 1 0 0-14 7 7 0 0 0 0 14Z" />
                    </svg>
                    <input type="text" readonly placeholder="Cari produk, pesanan, customer…"
                        class="w-full pl-9 pr-16 py-2 rounded-lg bg-gray-900 border border-gray-800 text-sm text-gray-200 placeholder-gray-500 focus:outline-none focus:ring-2 focus:ring-indigo-500/60 cursor-default">
                    <kbd
                        class="absolute right-2 top-1/2 -translate-y-1/2 hidden sm:inline-flex px-1.5 py-0.5
                            rounded border border-gray-700 text-[10px] text-gray-500">⌘K</kbd>
                </label>

                <div class="ml-auto flex items-center gap-1">
                    <button class="relative p-2 rounded-lg hover:bg-gray-800" aria-label="Notifikasi">
                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" stroke-width="1.8"
                            viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M15 17h5l-1.4-1.4A2 2 0 0 1 18 14.2V11a6 6 0 1 0-12 0v3.2c0 .5-.2 1-.6 1.4L4 17h5m6 0v1a3 3 0 0 1-6 0v-1" />
                        </svg>
                        <span
                            class="absolute top-1.5 right-1.5 w-2 h-2 rounded-full bg-red-500 ring-2 ring-gray-950"></span>
                    </button>

                    <button class="flex items-center gap-2 pl-1 pr-2 py-1 rounded-lg hover:bg-gray-800">
                        <span
                            class="w-8 h-8 rounded-full bg-gradient-to-br from-indigo-400 to-fuchsia-500 grid place-items-center text-sm font-bold">A</span>
                        <span class="hidden sm:block text-left leading-tight">
                            <span class="block text-xs font-semibold">Admin</span>
                            <span class="block text-[10px] text-gray-500">Super admin</span>
                        </span>
                    </button>
                </div>
            </header>

            {{-- ========== KONTEN ========== --}}
            <main class="p-4 sm:p-6 space-y-6">

                <div class="flex flex-wrap items-end justify-between gap-3">
                    <div>
                        <p class="text-xs text-gray-500">Overview</p>
                        <h1 class="text-2xl font-bold tracking-tight">Dashboard</h1>
                    </div>
                    <div class="flex gap-2">
                        <button
                            class="px-3 py-2 text-sm rounded-lg bg-gray-900 border border-gray-800 hover:bg-gray-800">
                            Ekspor
                        </button>
                        <button class="px-3 py-2 text-sm font-semibold rounded-lg bg-indigo-500 hover:bg-indigo-400">
                            + Tambah Produk
                        </button>
                    </div>
                </div>

                {{-- STAT CARDS (diisi JS) --}}
                <section id="stats-grid" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4"></section>

                {{-- CHART + PILLAR --}}
                <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                    <div class="xl:col-span-2 rounded-2xl bg-gray-900 border border-gray-800 p-5">
                        <div class="flex items-center justify-between">
                            <div>
                                <h2 class="font-semibold">Penjualan 2025</h2>
                                <p class="text-xs text-gray-500">Total pendapatan per bulan</p>
                            </div>
                            <select
                                class="text-xs rounded-lg bg-gray-950 border border-gray-800 px-2 py-1.5 text-gray-300">
                                <option>Tahun ini</option>
                                <option>Tahun lalu</option>
                            </select>
                        </div>
                        <div id="sales-chart" class="mt-6 flex items-end gap-2 h-48"></div>
                    </div>

                    <div class="rounded-2xl bg-gray-900 border border-gray-800 p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="font-semibold">Pillar Teratas</h2>
                            <a href="#" class="text-xs text-indigo-400 hover:text-indigo-300">Lihat semua</a>
                        </div>
                        <ul id="pillars-list" class="mt-4 space-y-4"></ul>
                        <p class="mt-5 text-[11px] text-gray-500 leading-relaxed">
                            Kontribusi penjualan tiap pillar dalam 30 hari terakhir.
                        </p>
                    </div>
                </section>

                {{-- ORDER + LOW STOCK --}}
                <section class="grid grid-cols-1 xl:grid-cols-3 gap-4">

                    <div class="xl:col-span-2 rounded-2xl bg-gray-900 border border-gray-800 overflow-hidden">
                        <div class="flex items-center justify-between px-5 py-4">
                            <h2 class="font-semibold">Pesanan Terbaru</h2>
                            <a href="#" class="text-xs text-indigo-400 hover:text-indigo-300">Semua pesanan →</a>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-sm">
                                <thead class="bg-gray-950/50 text-gray-500 text-xs uppercase tracking-wider">
                                    <tr>
                                        <th class="text-left font-medium px-5 py-3">Order</th>
                                        <th class="text-left font-medium px-5 py-3">Customer</th>
                                        <th class="text-left font-medium px-5 py-3">Pillar</th>
                                        <th class="text-right font-medium px-5 py-3">Total</th>
                                        <th class="text-center font-medium px-5 py-3">Status</th>
                                    </tr>
                                </thead>
                                <tbody id="orders-body" class="divide-y divide-gray-800"></tbody>
                            </table>
                        </div>
                    </div>

                    <div class="rounded-2xl bg-gray-900 border border-gray-800 p-5">
                        <div class="flex items-center justify-between">
                            <h2 class="font-semibold">Stok Menipis</h2>
                            <span id="lowstock-count"
                                class="text-[10px] font-bold px-2 py-0.5 rounded-full bg-red-500/15 text-red-300"></span>
                        </div>
                        <ul id="lowstock-list" class="mt-4 space-y-3"></ul>
                    </div>
                </section>

            </main>
        </div>
    </div>

    {{-- =====================================================================
        SCRIPT: DATA + RENDER
        ---------------------------------------------------------------------
        • Satu sumber data (ICONS, NAV_GROUPS, STATS, SALES, dst).
        • Render per section dengan template literal + map().join('').
        • escapeHtml untuk semua teks dinamis; rupiah untuk format harga.
    ===================================================================== --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {

            /* ================================================================
                1. DATA — ganti dengan data controller via  bila perlu
            ================================================================ */

            /** Path SVG ikon sidebar — dikumpulkan di sini agar markup tidak duplikat. */
            const ICONS = {
                home: 'M3 10.5 12 3l9 7.5V21a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1V10.5Z',
                box: 'M21 8l-9-5-9 5 9 5 9-5Zm0 0v8l-9 5-9-5V8',
                grid: 'M4 4h7v7H4V4Zm9 0h7v7h-7V4ZM4 13h7v7H4v-7Zm9 0h7v7h-7v-7Z',
                layers: 'M3 12l9-5 9 5-9 5-9-5Zm0 5 9 5 9-5',
                receipt: 'M6 3h12v18l-3-2-3 2-3-2-3 2V3Zm3 5h6M9 12h6',
                undo: 'M3 10a9 9 0 1 1 3 6.7M3 10V4m0 6h6',
                users: 'M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8Zm13 10v-2a4 4 0 0 0-3-3.9M16 3.1a4 4 0 0 1 0 7.8',
                shield: 'M12 3l8 3v6c0 5-3.5 7.5-8 9-4.5-1.5-8-4-8-9V6l8-3Z',
                chart: 'M4 20V10m6 10V4m6 16v-7m4 7H2',
                cog: 'M12 8a4 4 0 1 0 0 8 4 4 0 0 0 0-8Zm0-5v3m0 12v3M3 12h3m12 0h3M5.6 5.6l2.1 2.1m8.6 8.6 2.1 2.1M5.6 18.4l2.1-2.1m8.6-8.6 2.1-2.1',
            };

            /** Menu sidebar — dikelompokkan per domain. */
            const NAV_GROUPS = [{
                    group: null,
                    items: [{
                        label: 'Dashboard',
                        icon: 'home',
                        active: true
                    }, ]
                },
                {
                    group: 'Katalog',
                    items: [{
                            label: 'Produk',
                            icon: 'box',
                            badge: '1.284'
                        },
                        {
                            label: 'Pillars',
                            icon: 'grid',
                            badge: '10'
                        },
                        {
                            label: 'Stok',
                            icon: 'layers'
                        },
                    ]
                },
                {
                    group: 'Transaksi',
                    items: [{
                            label: 'Pesanan',
                            icon: 'receipt',
                            badge: '23',
                            badgeColor: 'bg-indigo-500 text-white'
                        },
                        {
                            label: 'Pengembalian',
                            icon: 'undo'
                        },
                    ]
                },
                {
                    group: 'Pengguna',
                    items: [{
                            label: 'Customer',
                            icon: 'users'
                        },
                        {
                            label: 'Admin',
                            icon: 'shield'
                        },
                    ]
                },
                {
                    group: 'Lainnya',
                    items: [{
                            label: 'Laporan',
                            icon: 'chart'
                        },
                        {
                            label: 'Pengaturan',
                            icon: 'cog'
                        },
                    ]
                },
            ];

            /** 4 kartu statistik atas. */
            const STATS = [{
                    label: 'Pendapatan',
                    value: 'Rp182,4 jt',
                    delta: '+12,5%',
                    up: true,
                    note: 'vs bulan lalu'
                },
                {
                    label: 'Pesanan',
                    value: '3.847',
                    delta: '+8,1%',
                    up: true,
                    note: 'vs bulan lalu'
                },
                {
                    label: 'Produk Aktif',
                    value: '1.284',
                    delta: '+24',
                    up: true,
                    note: 'produk baru'
                },
                {
                    label: 'Pengguna Baru',
                    value: '612',
                    delta: '-2,3%',
                    up: false,
                    note: 'vs bulan lalu'
                },
            ];

            /** Grafik penjualan 12 bulan (tinggi dalam persen). */
            const MONTHS = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
            const SALES = [35, 52, 44, 68, 73, 58, 81, 64, 92, 78, 88, 95];

            /** Kontribusi penjualan per pillar (top 5). */
            const PILLARS_PERF = [{
                    name: 'Health',
                    pct: 84,
                    color: 'bg-emerald-500'
                },
                {
                    name: 'Finance',
                    pct: 71,
                    color: 'bg-indigo-500'
                },
                {
                    name: 'Technology',
                    pct: 66,
                    color: 'bg-sky-500'
                },
                {
                    name: 'Knowledge',
                    pct: 58,
                    color: 'bg-violet-500'
                },
                {
                    name: 'Home & Living',
                    pct: 43,
                    color: 'bg-amber-500'
                },
            ];

            /** Pesanan terbaru. */
            const ORDERS = [{
                    id: '#ORD-1042',
                    customer: 'Budi Santoso',
                    pillar: 'Technology',
                    total: 1299000,
                    status: 'Dikirim'
                },
                {
                    id: '#ORD-1041',
                    customer: 'Siti Aminah',
                    pillar: 'Health',
                    total: 349000,
                    status: 'Diproses'
                },
                {
                    id: '#ORD-1040',
                    customer: 'Rizky Pratama',
                    pillar: 'Finance',
                    total: 2100000,
                    status: 'Selesai'
                },
                {
                    id: '#ORD-1039',
                    customer: 'Dewi Lestari',
                    pillar: 'Beauty',
                    total: 189000,
                    status: 'Dibatalkan'
                },
            ];

            /** Peta warna badge status (dipetakan dari string). */
            const STATUS_STYLE = {
                'Dikirim': 'bg-sky-500/15 text-sky-300 ring-sky-500/30',
                'Diproses': 'bg-amber-500/15 text-amber-300 ring-amber-500/30',
                'Selesai': 'bg-emerald-500/15 text-emerald-300 ring-emerald-500/30',
                'Dibatalkan': 'bg-red-500/15 text-red-300 ring-red-500/30',
            };

            /** Stok menipis. */
            const LOW_STOCK = [{
                    name: 'Wireless Earbuds Pro',
                    stock: 3
                },
                {
                    name: 'Vitamin D3 1000IU',
                    stock: 5
                },
                {
                    name: 'Buku Atomic Habits',
                    stock: 8
                },
            ];

            /* ================================================================
                2. UTIL
            ================================================================ */
            const escapeHtml = (s) => String(s ?? '')
                .replaceAll('&', '&amp;').replaceAll('<', '&lt;')
                .replaceAll('>', '&gt;').replaceAll('"', '&quot;');

            const rupiah = (n) => 'Rp' + Number(n).toLocaleString('id-ID');

            /* ================================================================
                3. RENDER: Sidebar nav
            ================================================================ */
            const navEl = document.getElementById('sidebar-nav');
            navEl.innerHTML = NAV_GROUPS.map(section => `
        <div>
            ${section.group ? `<p class="px-2 mb-1 text-[11px] font-semibold uppercase tracking-wider text-gray-500">${escapeHtml(section.group)}</p>` : ''}
            <div class="space-y-1">
                ${section.items.map(item => {
                    const cls = item.active
                        ? 'bg-indigo-500/15 text-indigo-300 ring-1 ring-inset ring-indigo-500/40'
                        : 'text-gray-400 hover:bg-gray-800 hover:text-gray-100';
                    const badgeCls = item.badgeColor || 'bg-gray-800 text-gray-400';
                    return `
                                                <a href="#" class="flex items-center gap-3 px-3 py-2 rounded-lg text-sm transition ${cls}">
                                                    <svg class="w-5 h-5 shrink-0" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                                        <path d="${ICONS[item.icon] || ''}" />
                                                    </svg>
                                                    <span class="flex-1">${escapeHtml(item.label)}</span>
                                                    ${item.badge ? `<span class="text-[10px] font-semibold px-2 py-0.5 rounded-full ${badgeCls}">${escapeHtml(item.badge)}</span>` : ''}
                                                </a>
                                            `;
                }).join('')}
            </div>
        </div>
    `).join('');

            /* ================================================================
                4. RENDER: Stat cards
            ================================================================ */
            const statsEl = document.getElementById('stats-grid');
            statsEl.innerHTML = STATS.map(s => `
        <div class="rounded-2xl bg-gray-900 border border-gray-800 p-5">
            <p class="text-xs text-gray-500">${escapeHtml(s.label)}</p>
            <p class="mt-2 text-2xl font-bold tracking-tight">${escapeHtml(s.value)}</p>
            <div class="mt-3 flex items-center gap-2 text-xs">
                <span class="font-semibold ${s.up ? 'text-emerald-400' : 'text-red-400'}">
                    ${s.up ? '▲' : '▼'} ${escapeHtml(s.delta)}
                </span>
                <span class="text-gray-500">${escapeHtml(s.note)}</span>
            </div>
        </div>
    `).join('');

            /* ================================================================
                5. RENDER: Sales chart (CSS bar chart)
            ================================================================ */
            const salesEl = document.getElementById('sales-chart');
            salesEl.innerHTML = SALES.map((h, i) => `
        <div class="flex-1 flex flex-col items-center gap-1 group">
            <div class="w-full rounded-t-md bg-indigo-500/70 group-hover:bg-indigo-400 transition" style="height: ${h}%"></div>
            <span class="text-[10px] text-gray-500">${MONTHS[i]}</span>
        </div>
    `).join('');

            /* ================================================================
                6. RENDER: Pillar performance
            ================================================================ */
            const pillarsEl = document.getElementById('pillars-list');
            pillarsEl.innerHTML = PILLARS_PERF.map(p => `
        <li>
            <div class="flex items-center justify-between text-sm">
                <span class="text-gray-300">${escapeHtml(p.name)}</span>
                <span class="text-gray-500">${p.pct}%</span>
            </div>
            <div class="mt-1.5 h-2 rounded-full bg-gray-800 overflow-hidden">
                <div class="h-full rounded-full ${p.color}" style="width: ${p.pct}%"></div>
            </div>
        </li>
    `).join('');

            /* ================================================================
                7. RENDER: Orders table body
            ================================================================ */
            const ordersEl = document.getElementById('orders-body');
            ordersEl.innerHTML = ORDERS.map(o => `
        <tr class="hover:bg-gray-800/40 transition">
            <td class="px-5 py-3 font-mono text-xs text-gray-400">${escapeHtml(o.id)}</td>
            <td class="px-5 py-3 text-gray-200">${escapeHtml(o.customer)}</td>
            <td class="px-5 py-3 text-gray-400">${escapeHtml(o.pillar)}</td>
            <td class="px-5 py-3 text-right text-gray-200">${rupiah(o.total)}</td>
            <td class="px-5 py-3 text-center">
                <span class="inline-block px-2 py-1 text-[11px] font-semibold rounded-full ring-1 ring-inset ${STATUS_STYLE[o.status] || ''}">
                    ${escapeHtml(o.status)}
                </span>
            </td>
        </tr>
    `).join('');

            /* ================================================================
                8. RENDER: Low stock list + counter
            ================================================================ */
            document.getElementById('lowstock-count').textContent = `${LOW_STOCK.length} item`;

            const lowstockEl = document.getElementById('lowstock-list');
            lowstockEl.innerHTML = LOW_STOCK.map(ls => `
        <li class="flex items-center gap-3">
            <span class="grid place-items-center w-10 h-10 rounded-lg bg-gray-800 text-gray-500 text-[10px]">IMG</span>
            <div class="min-w-0 flex-1">
                <p class="text-sm text-gray-200 truncate">${escapeHtml(ls.name)}</p>
                <p class="text-xs text-gray-500">Sisa ${ls.stock} unit</p>
            </div>
            <a href="#" class="text-xs font-semibold text-indigo-400 hover:text-indigo-300">Restock</a>
        </li>
    `).join('');
        });
    </script>

</body>

</html>
