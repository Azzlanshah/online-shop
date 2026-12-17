<footer class="w-full px-6 sm:px-10 py-5">
    <div
        class="max-w-7xl mx-auto flex flex-col sm:flex-row
                items-center justify-between gap-3
                border-t border-gray-800 pt-5">

        <p class="text-xs text-gray-500">
            &copy; {{ date('Y') }} Lotus Corp.
            All rights reserved.
        </p>

        <div class="flex items-center gap-5 text-xs text-gray-500">
            <a href="{{ route('home') }}" class="hover:text-white transition">
                Home
            </a>

            <a href="{{ route('about-us') }}" class="hover:text-white transition">
                About Us
            </a>

            <a href="{{ route('contact.index') }}" class="hover:text-white transition">
                Contact
            </a>
        </div>

    </div>
</footer>
