<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('favicon.png') }}">

    <script>
        (() => {
            let theme = null;
            try {
                theme = localStorage.getItem('railway-theme');
            } catch {
                // Fall back to the system preference when browser storage is unavailable.
            }

            document.documentElement.dataset.bsTheme = theme || (
                window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
            );
        })();
    </script>

    <title>{{ config('app.name', 'Railway Fault Detection') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body>
    <div class="app-shell d-lg-flex">
        @include('components.sidebar')

        <main class="app-main">
            <header class="app-topbar d-flex align-items-center gap-3">
                <button class="mobile-nav-toggle d-lg-none" type="button" data-bs-toggle="offcanvas"
                    data-bs-target="#app-sidebar" aria-controls="app-sidebar" aria-label="Open navigation menu">
                    <i class="fa-solid fa-bars" aria-hidden="true"></i>
                </button>

                <div class="d-flex flex-column">
                    <span class="topbar-title">Railway Track Fault Detection</span>
                    <span class="topbar-caption d-none d-sm-inline">AI-powered inspection workspace</span>
                </div>

                <div class="ms-auto">
                    <button type="button" id="theme-toggle" class="btn theme-toggle rounded-pill px-3"
                        aria-label="Enable dark mode" aria-pressed="false">
                        <i id="theme-toggle-icon" class="theme-toggle-icon fa-solid fa-moon" aria-hidden="true"></i>
                        <span id="theme-toggle-label" class="theme-toggle-label">Dark mode</span>
                    </button>
                </div>
            </header>

            <div class="page-content">
                @if (session()->has('success'))
                    <div class="page-shell alert alert-success alert-dismissible fade show rounded-3 mb-4"
                        role="alert">
                        {{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if (session()->has('error'))
                    <div class="page-shell alert alert-danger alert-dismissible fade show rounded-3 mb-4"
                        role="alert">
                        {{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                {{ $slot }}
            </div>
        </main>
    </div>

    @livewireScripts
</body>

</html>
