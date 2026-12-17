<nav class="w-full px-6 sm:px-10 py-5">
    <div class="max-w-7xl mx-auto flex items-center justify-between">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-3">
            <img src="{{ asset('assets/logo/logo.png') }}" alt="" class="w-10 h-10">

            <div>
                <h1 class="text-white text-lg font-bold tracking-wide">
                    LOTUS
                </h1>
                <p class="text-gray-500 text-xs">
                    Grow in Every Aspect.
                </p>
            </div>
        </a>

        {{-- Back to Home --}}
        <a href="{{ route('home') }}"
            class="flex items-center gap-2 text-sm text-gray-400
                  hover:text-white transition">

            <span>&larr;</span>
            <span>Back to Home</span>
        </a>

    </div>
</nav>
