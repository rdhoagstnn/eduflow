<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="dark">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'EduFlow') }}</title>

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <script>
            try {
                document.documentElement.dataset.theme = localStorage.getItem('eduflow-theme') || 'dark';
                if (localStorage.getItem('eduflow-jadwal') === '1') document.documentElement.dataset.jadwal = '1';
                if (localStorage.getItem('eduflow-catatan') === '1') document.documentElement.dataset.catatan = '1';
                }
            catch (e) {}
</script>

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div x-data="appShell" :class="{ 'ws-ready': ready }" class="app-shell">
            @include('layouts.navigation')

            <div class="app-content">
                @isset($header)
                    <header class="app-header">
                        {{ $header }}
                    </header>
                @endisset

                <main>
                    {{ $slot }}
                </main>
            </div>

            <nav class="dock" aria-label="Navigasi utama">
    @isset($dockKiri)
        {{ $dockKiri }}
    @endisset

    <a href="{{ route('workspaces.index') }}" class="dock-item {{ request()->routeIs('workspaces.*') ? 'active' : '' }}">
        <span class="dock-dot"></span> Workspace
    </a>

    @isset($dockKanan)
        {{ $dockKanan }}
    @endisset
</nav>
        </div>
    </body>
</html>