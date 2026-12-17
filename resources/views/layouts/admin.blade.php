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
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        dark: '#000000',
                        light: '#ffffff',
                    }
                }
            }
        }
    </script>

    {{-- TRIK CSS UNTUK MENCEGAH GESER SAMPING --}}
    <style>
        html,
        body {
            max-width: 100vw;
            max-height: 100vh;
        }
    </style>

    <script src="{{ mix('js/app.js') }}" defer></script>
</head>

<body class="min-h-screen max-h-screen bg-gray-950 text-white font-sans grid grid-cols-10">

    <aside class="col-span-2">
        @include('partials.admin.sidebar')
    </aside>


    <div class="col-span-8">
        <nav class="col-span-10">
            @include('partials.admin.topbar')
        </nav>
        <main class="max-h-[calc(100vh-4rem)] overflow-auto ml-3 mt-4 pr-2 pb-2">
            @yield('content')
        </main>
    </div>

</body>

</html>
