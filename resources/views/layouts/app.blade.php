<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <!-- ✅ FIX ALPINE -->
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>

<body class="font-sans antialiased">
    @if(Auth::check() && Auth::user()->role === 'admin')
        <div class="flex h-screen bg-[#f4f7f6] overflow-hidden">
            @include('layouts.sidebar')

            <div class="flex-1 flex flex-col overflow-hidden">
                @if (isset($header))
                <header class="bg-[#1a2233] shadow z-10">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
                @endif

                <main class="flex-1 overflow-x-hidden overflow-y-auto bg-[#f4f7f6]">
                    {{ $slot }}
                </main>
            </div>
        </div>
    @else
        <div class="min-h-screen bg-white-900">
            @include('layouts.navigation')

            @if (isset($header))
            <header class="bg-[#1a2233] shadow">
                <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                    {{ $header }}
                </div>
            </header>
            @endif

            <main>
                {{ $slot }}
            </main>
        </div>
    @endif

    @stack('scripts')
        <script>
        setInterval(() => {
            const el = document.getElementById('currentTimeAdmin');
            if (el) {
                el.innerHTML = new Date().toLocaleTimeString('id-ID');
            }
        }, 1000);
    </script>
</body>

</html>