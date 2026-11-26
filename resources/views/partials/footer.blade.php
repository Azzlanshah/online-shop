<footer class="bg-black text-white border-t border-gray-600 mt-10 overflow-hidden">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10 md:py-16">

        {{-- ATAS --}}
        <div class="flex flex-col md:flex-row justify-between items-center md:items-start gap-12 md:gap-8">

            {{-- Kiri --}}
            <div class="w-full md:w-[40%] flex flex-col items-center text-center md:items-start md:text-left">
                <img src="{{ asset('assets/logo/logo_master_no-bg.png') }}" alt="Logo Lotus" class="h-32 md:h-64 w-32 md:w-auto">
                
                <p class="w-full md:w-3/4 text-gray-300 text-sm md:text-base leading-relaxed mt-6">
                    Pilihan produk terbaik untuk membantu Anda berkembang di setiap aspek kehidupan.
                </p>
                
                <div class="flex flex-row items-center justify-center md:justify-start gap-8 mt-8 md:mt-16">
                    <a href="https://www.instagram.com/lotusid.69" target="_blank" class="flex gap-2 w-fit hover:opacity-70 transition-opacity">
                        <img src="{{ asset('assets/icons/instagram.svg') }}" alt="Instagram" class="w-8 h-8 brightness-0 invert">
                    </a>
                    <a href="https://www.tiktok.com/@lotusid.69" target="_blank" class="flex gap-2 w-fit hover:opacity-70 transition-opacity">
                        <img src="{{ asset('assets/icons/tiktok.svg') }}" alt="TikTok" class="w-8 h-8 brightness-0 invert">
                    </a>
                    <a href="mailto:lotusid.69@gmail.com" class="flex gap-2 w-fit hover:opacity-70 transition-opacity">
                        <img src="{{ asset('assets/icons/mail.svg') }}" alt="Email" class="w-10 h-10 brightness-0 invert">
                    </a>
                </div>
            </div>

            {{-- Tengah --}}
            <div class="w-full md:flex-1 md:ml-8 flex flex-col items-center md:items-start">
                
                {{-- Tampilan Laptop (Desktop) --}}
                <div class="hidden md:block w-full">
                    <h3 class="uppercase text-base font-bold tracking-widest mb-6 text-white">Pillars</h3>
                    <div class="flex flex-col items-start space-y-4">
                        <!-- Warna teks dikembalikan menjadi putih -->
                        <a href="/product/pillar/health" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Health</a>
                        <a href="/product/pillar/finance" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Finance</a>
                        <a href="/product/pillar/knowledge" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Knowledge</a>
                        <a href="/product/pillar/relationships" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Relationships</a>
                        <a href="/product/pillar/career" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Career</a>
                        <a href="/product/pillar/mindset" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Mindset</a>
                        <a href="/product/pillar/lifestyle" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Lifestyle</a>
                        <a href="/product/pillar/purpose" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Purpose</a>
                        <a href="/product/pillar/home" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Home</a>
                        <a href="/product/pillar/style" class="w-fit text-[15px] text-white border-b border-transparent hover:border-white transition-colors duration-200">Style</a>
                    </div>
                </div>

                {{-- Tampilan HP (Dropdown) --}}
                <div class="block md:hidden w-full text-center">
                    <details class="group w-full text-center">
                        <summary class="uppercase text-base font-bold tracking-widest list-none flex justify-center items-center gap-2 cursor-pointer pb-2 text-white">
                            Pillars
                            <span class="group-open:rotate-180 transition-transform duration-300 flex items-center">
                                <svg xmlns="http://www.w3.org/2000/svg" width="14" height="14" viewBox="0 0 24 24" fill="currentColor"><path d="M12 21L2 3h20L12 21z"/></svg>
                            </span>
                        </summary>
                        <div class="flex flex-col items-center space-y-6 mt-2">
                            <!-- Warna teks dikembalikan menjadi putih/abu terang -->
                            <a href="/product/pillar/health" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Health</a>
                            <a href="/product/pillar/finance" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Finance</a>
                            <a href="/product/pillar/knowledge" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Knowledge</a>
                            <a href="/product/pillar/relationships" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Relationships</a>
                            <a href="/product/pillar/career" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Career</a>
                            <a href="/product/pillar/mindset" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Mindset</a>
                            <a href="/product/pillar/lifestyle" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Lifestyle</a>
                            <a href="/product/pillar/purpose" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Purpose</a>
                            <a href="/product/pillar/home" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Home</a>
                            <a href="/product/pillar/style" class="w-fit text-sm text-white hover:text-gray-400 transition-colors">Style</a>
                        </div>
                    </details>
                </div>

            </div>

            {{-- Kanan --}}
            <div class="w-full md:w-[30%] border border-gray-700 p-6 rounded-xl bg-gray-900/50 mt-6 md:mt-0">
                @if (session('success'))
                    <div class="bg-green-900 border border-green-700 text-green-200 p-4 rounded-lg mb-6 text-sm text-center">
                        {{ session('success') }}
                    </div>
                @endif

                <form action="{{ route('contact.send') }}" method="POST">
                    @csrf
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium text-gray-200 text-left">Nama Lengkap</label>
                        <input type="text" name="name" required class="w-full bg-black border border-gray-600 p-3 rounded-lg text-white focus:outline-none focus:border-gray-400 text-sm">
                    </div>
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium text-gray-200 text-left">Email</label>
                        <input type="email" name="email" required class="w-full bg-black border border-gray-600 p-3 rounded-lg text-white focus:outline-none focus:border-gray-400 text-sm">
                    </div>
                    <div class="mb-5">
                        <label class="block mb-2 text-sm font-medium text-gray-200 text-left">Pesan</label>
                        <textarea name="message" rows="4" required class="w-full bg-black border border-gray-600 p-3 rounded-lg text-white focus:outline-none focus:border-gray-400 text-sm"></textarea>
                    </div>
                    <button type="submit" class="w-full bg-white text-black font-bold py-3 rounded-lg hover:bg-gray-300 transition-colors text-sm">
                        Kirim Pesan
                    </button>
                </form>
            </div>
        </div>

        {{-- BAWAH --}}
        <div class="border-t border-gray-600 text-center mt-16 md:mt-24 pt-8 pb-4">
            
            {{-- Menu Tautan Bawah --}}
            <ul class="flex flex-row flex-wrap justify-center items-center gap-x-2 gap-y-4 md:gap-x-0 md:gap-y-4 md:divide-x md:divide-gray-300 text-gray-300 text-[11px] md:text-sm tracking-wider uppercase mb-8">
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">User Agreement</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">Privacy Policy</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">Your South Sumatra Privacy Rights</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">Accessibility Help</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">Masthead</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">Visual Stories</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="#" class="hover:underline underline-offset-4 transition-all">Site Map</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="/" class="hover:underline underline-offset-4 transition-all">Home</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="/product" class="hover:underline underline-offset-4 transition-all">Product</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="/about-us" class="hover:underline underline-offset-4 transition-all">About Us</a>
                    <span class="md:hidden inline-block w-px h-3 bg-gray-300 mx-2"></span>
                </li>
                <li class="md:px-4 flex items-center">
                    <a href="/contact" class="hover:underline underline-offset-4 transition-all">Contact</a>
                </li>
            </ul>

            {{-- Copyright --}}
            <p class="text-gray-400 text-[10px] md:text-xs leading-relaxed max-w-4xl mx-auto">&copy; 2026 Lotus. All rights reserved.</p>
        </div>
    </div>
</footer>