<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    {{-- ICON --}}
    <link rel="icon" href="{{ asset('assets/logo/logo.png') }}">

    {{-- TITLE --}}
    <title>Lotus - Grow in Every Aspect</title>

    {{-- CSS --}}
    <script src="https://cdn.tailwindcss.com"></script>

    {{-- TRIK CSS UNTUK MENCEGAH GESER SAMPING --}}
    <style>
        html,
        body {
            max-width: 100vw;
            overflow-x: hidden;
        }
    </style>

    <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body class="min-h-screen bg-gray-950 text-white font-sans flex flex-col">

    @if (empty($hideNavbar))
        @include('partials.shop.navbar')
    @endif

    <main class="flex-grow">
        @yield('content')
    </main>

    @if (empty($hideFooter))
        @include('partials.shop.footer')
    @endif

</body>

</html>
