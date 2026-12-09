<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <title>@hasSection('title')@yield('title') · @endif ACCO Inquiries</title>

    {{-- Theme before first paint: saved choice, else the device setting. --}}
    <script>
        (function () {
            var saved = null;
            try { saved = localStorage.getItem('theme'); } catch (e) {}
            var dark = saved ? saved === 'dark' : window.matchMedia('(prefers-color-scheme: dark)').matches;
            if (dark) document.documentElement.classList.add('dark-theme');
        })();
    </script>
    <meta name="theme-color" content="#F3F6FB" media="(prefers-color-scheme: light)">
    <meta name="theme-color" content="#0A1222" media="(prefers-color-scheme: dark)">
    <meta name="apple-mobile-web-app-capable" content="yes">
    <meta name="mobile-web-app-capable" content="yes">
    <meta name="apple-mobile-web-app-title" content="ACCO">
    <meta name="apple-mobile-web-app-status-bar-style" content="default">
    <link rel="manifest" href="@modernAsset('manifest.webmanifest')">
    <link rel="icon" type="image/png" href="@modernAsset('assets/img/Favicon.png')">
    <link rel="apple-touch-icon" href="@modernAsset('assets/img/app-icon-192.png')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    <link rel="stylesheet" href="@modernAsset('css/acco-app.css')?v=@assetVersion('css/acco-app.css')">

    @stack('styles')
</head>
<body class="acco">
    @include('partials.preloader')
    <div class="acco-progress" id="acco-progress" aria-hidden="true"><i></i></div>
    <a href="#acco-main" class="visually-hidden-focusable">Skip to content</a>

    <div class="acco-shell">
        <x-side-nav :user="$currentUser ?? null" :counts="$navCounts ?? []" :project-types="$sidebarProjectTypes ?? collect()" :statuses="$sidebarStatuses ?? []" />

        <div class="acco-main">
            <x-top-bar :back="trim($__env->yieldContent('back')) ?: null" />

            <main class="acco-page" id="acco-main" tabindex="-1">
                @yield('content')
            </main>
        </div>
    </div>

    <x-tab-bar :counts="$navCounts ?? []" />
    <x-more-sheet :statuses="$sidebarStatuses ?? []" :project-types="$sidebarProjectTypes ?? collect()" />

    <div class="acco-toasts" id="acco-toasts" aria-live="polite" aria-atomic="false"></div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
    <script src="@modernAsset('js/acco-app.js')?v=@assetVersion('js/acco-app.js')"></script>

    @stack('scripts')
</body>
</html>
