<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IMS Dashboard')</title>

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Design tokens, reused by later pages */
        :root {
            --ims-ink: #0c2a30;
            --ims-primary: #0f766e;
            --ims-accent: #f2b544;
            --ims-canvas: #f3f7f6;
            --ims-line: #dde7e5;
        }

        body { font-family: 'Plus Jakarta Sans', ui-sans-serif, system-ui, sans-serif; background: var(--ims-canvas); }

        .ims-sidebar { background: var(--ims-ink); }

        /* Hide the sidebar scrollbar (the menu still scrolls) */
        .ims-sidebar nav { scrollbar-width: none; }
        .ims-sidebar nav::-webkit-scrollbar { display: none; }

        .ims-link { color: #b7cdd0; transition: background-color .2s, color .2s, padding .2s; }
        .ims-link:hover { background: rgba(255, 255, 255, .07); color: #fff; padding-left: 1.25rem; }
        .ims-link svg { transition: transform .2s; }
        .ims-link:hover svg { transform: scale(1.12); }

        /* Active item opens into the page canvas */
        .ims-link[aria-current="page"] { background: var(--ims-canvas); color: var(--ims-ink); font-weight: 700; }
        .ims-link[aria-current="page"] svg { color: var(--ims-primary); }

        :where(a, button, summary, input, select, textarea):focus-visible {
            outline: 3px solid var(--ims-accent);
            outline-offset: 2px;
        }

        /* Opacity only, so modals inside pages keep their positioning */
        .ims-page { animation: ims-fade .35s ease-out; }
        .ims-menu[open] .ims-menu-panel { animation: ims-drop .18s ease-out; }

        @keyframes ims-fade { from { opacity: 0; } }
        @keyframes ims-drop { from { opacity: 0; transform: translateY(-6px); } }

        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after { animation: none !important; transition: none !important; }
        }
    </style>

    @stack('styles')
</head>
<body class="text-slate-800 antialiased">

    @php
        $navGroups = [
            '' => [
                ['label' => 'Dashboard', 'route' => 'dashboard', 'active' => 'dashboard',
                 'icon' => 'M4 4h7v7H4zM13 4h7v4h-7zM13 11h7v9h-7zM4 14h7v6H4z'],
            ],
            'Management' => [
                ['label' => 'Products', 'route' => 'products.index', 'active' => 'products.*',
                 'icon' => 'M12 3l8 4.5v9L12 21l-8-4.5v-9zM4 7.5l8 4.5 8-4.5M12 12v9'],
                ['label' => 'Categories', 'route' => 'categories.index', 'active' => 'categories.*',
                 'icon' => 'M4 5h6l2 2h8v12H4z'],
                ['label' => 'Suppliers', 'route' => 'suppliers.index', 'active' => 'suppliers.*',
                 'icon' => 'M3 6h11v10H3zM14 10h4l3 3v3h-7M7 16v2M17 16v2'],
                ['label' => 'Customers', 'route' => 'customers.index', 'active' => 'customers.*',
                 'icon' => 'M12 12a4 4 0 100-8 4 4 0 000 8zM4 21c0-4 3.5-6 8-6s8 2 8 6'],
                ['label' => 'Purchases', 'route' => 'purchases.index', 'active' => 'purchases.*',
                 'icon' => 'M12 3v12M7 10l5 5 5-5M4 20h16'],
                ['label' => 'Sales', 'route' => 'sales.index', 'active' => 'sales.*',
                 'icon' => 'M3 4h3l2.5 11h10L21 7H7M10 20h.01M17 20h.01'],
            ],
            'Analytics' => [
                ['label' => 'Reports', 'route' => 'reports.index', 'active' => 'reports.*',
                 'icon' => 'M4 20V4M4 20h16M8 16v-4M13 16V8M18 16v-6'],
            ],
        ];
    @endphp

    <div class="min-h-screen flex">

        <!-- Mobile overlay -->
        <div id="ims-overlay"
             class="fixed inset-0 z-30 bg-slate-950/50 opacity-0 pointer-events-none transition-opacity duration-300 lg:hidden"></div>

        <!-- Sidebar -->
        <aside id="ims-sidebar"
               class="ims-sidebar fixed inset-y-0 left-0 z-40 flex w-64 shrink-0 flex-col text-white -translate-x-full transition-transform duration-300 ease-out lg:sticky lg:top-0 lg:h-screen lg:translate-x-0">

            <div class="flex items-center justify-between px-6 py-6">
                <a href="{{ route('dashboard') }}" class="flex items-center gap-3">
                    <span class="flex h-10 w-10 items-center justify-center rounded-xl text-lg font-extrabold"
                          style="background: var(--ims-accent); color: var(--ims-ink)">I</span>
                    <span>
                        <span class="block text-xl font-extrabold tracking-wide">IMS</span>
                        <span class="block text-xs text-teal-100/60">Inventory Management</span>
                    </span>
                </a>

                <button type="button" id="ims-close" aria-label="Close menu"
                        class="rounded-lg p-2 text-teal-100 hover:bg-white/10 lg:hidden">&#10005;</button>
            </div>

            <nav class="min-h-0 flex-1 overflow-y-auto py-2 pl-4" aria-label="Main">
                @foreach ($navGroups as $heading => $items)
                    @if ($heading !== '')
                        <p class="px-3 pb-2 pt-6 text-xs font-semibold text-teal-100/50">{{ $heading }}</p>
                    @endif

                    <div class="space-y-1">
                        @foreach ($items as $item)
                            <a href="{{ route($item['route']) }}"
                               class="ims-link flex items-center gap-3 rounded-l-2xl px-4 py-3 text-sm"
                               @if (request()->routeIs($item['active'])) aria-current="page" @endif>
                                <svg class="h-5 w-5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                     stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="{{ $item['icon'] }}" />
                                </svg>
                                {{ $item['label'] }}
                            </a>
                        @endforeach
                    </div>
                @endforeach
            </nav>

            <div class="border-t border-white/10 px-6 py-5">
                <p class="text-sm font-semibold">IMS System</p>
                <p class="mt-1 text-xs text-teal-100/50">Management Portal</p>
            </div>
        </aside>

        <!-- Main content -->
        <div id="ims-main" class="flex min-w-0 flex-1 flex-col">

            <!-- Top navbar -->
            <header class="sticky top-0 z-20 flex h-20 items-center justify-between gap-3 border-b bg-white/90 px-4 backdrop-blur sm:px-8"
                    style="border-color: var(--ims-line)">

                <div class="flex min-w-0 items-center gap-3">
                    <button type="button" id="ims-open" aria-label="Open menu" aria-controls="ims-sidebar" aria-expanded="false"
                            class="rounded-xl border border-slate-200 p-2.5 transition hover:bg-slate-100 active:scale-95 lg:hidden">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" aria-hidden="true">
                            <path d="M4 6h16M4 12h16M4 18h16" />
                        </svg>
                    </button>

                    <div class="min-w-0">
                        <h2 class="truncate text-lg font-bold sm:text-xl">@yield('page-title', 'Dashboard')</h2>
                        <p class="hidden text-xs text-slate-500 sm:block">Welcome to your workspace</p>
                    </div>
                </div>

                <!-- User menu -->
                <details class="ims-menu relative">
                    <summary class="flex cursor-pointer list-none items-center gap-3 rounded-2xl p-1.5 transition hover:bg-slate-100 [&::-webkit-details-marker]:hidden">
                        <span class="hidden text-right md:block">
                            <span class="block text-sm font-semibold">{{ Auth::user()->name }}</span>
                            <span class="block text-xs capitalize text-slate-500">{{ Auth::user()->role }}</span>
                        </span>
                        <span class="flex h-10 w-10 items-center justify-center rounded-full bg-teal-100 font-bold text-teal-800">
                            {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                        </span>
                        <span class="text-xs text-slate-400" aria-hidden="true">&#9662;</span>
                    </summary>

                    <div class="ims-menu-panel absolute right-0 mt-2 w-56 rounded-2xl border border-slate-200 bg-white p-2 shadow-xl">
                        <div class="border-b border-slate-100 px-3 py-2 md:hidden">
                            <p class="truncate text-sm font-semibold">{{ Auth::user()->name }}</p>
                            <p class="text-xs capitalize text-slate-500">{{ Auth::user()->role }}</p>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit"
                                    class="w-full rounded-xl px-3 py-2.5 text-left text-sm font-semibold text-red-600 transition hover:bg-red-50 active:scale-95">
                                Logout
                            </button>
                        </form>
                    </div>
                </details>
            </header>

            <!-- Page content -->
            <main class="ims-page flex-1 p-4 sm:p-6 lg:p-8">
                @yield('content')
            </main>
        </div>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('ims-sidebar');
            const overlay = document.getElementById('ims-overlay');
            const main = document.getElementById('ims-main');
            const openBtn = document.getElementById('ims-open');
            const closeBtn = document.getElementById('ims-close');
            const menu = document.querySelector('.ims-menu');
            const desktop = window.matchMedia('(min-width: 1024px)');
            let open = false;

            function render() {
                const drawer = !desktop.matches && open;
                sidebar.classList.toggle('-translate-x-full', !drawer);
                overlay.classList.toggle('opacity-0', !drawer);
                overlay.classList.toggle('pointer-events-none', !drawer);
                sidebar.inert = !desktop.matches && !open;
                main.inert = drawer;
                openBtn.setAttribute('aria-expanded', String(drawer));
                document.body.style.overflow = drawer ? 'hidden' : '';
            }

            function setOpen(value) {
                open = value;
                render();
                if (!desktop.matches) (value ? closeBtn : openBtn).focus();
            }

            openBtn.addEventListener('click', () => setOpen(true));
            closeBtn.addEventListener('click', () => setOpen(false));
            overlay.addEventListener('click', () => setOpen(false));
            desktop.addEventListener('change', () => { open = false; render(); });

            document.addEventListener('keydown', (e) => {
                if (e.key !== 'Escape') return;
                menu.open = false;
                if (open) setOpen(false);
            });

            document.addEventListener('click', (e) => {
                if (!menu.contains(e.target)) menu.open = false;
            });

            render();
        })();
    </script>

    @stack('scripts')
</body>
</html>