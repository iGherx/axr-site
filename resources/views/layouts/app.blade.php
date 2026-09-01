<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>{{ $title ?? 'AXR Company' }}</title>

        @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
            @vite(['resources/css/app.css', 'resources/js/app.js'])
        @else
            <script src="https://cdn.tailwindcss.com"></script>
        @endif

        @stack('styles')
    </head>
    <body class="min-h-screen bg-gray-950 text-gray-100 antialiased">
        <div
            data-sidebar-root
            class="relative min-h-screen bg-[radial-gradient(circle_at_top,_rgba(75,85,99,0.25),_transparent_35%),linear-gradient(180deg,_#111827_0%,_#030712_100%)]"
        >
            <div
                data-sidebar-overlay
                class="fixed inset-0 z-30 hidden bg-gray-950/70 lg:hidden"
            ></div>

            <aside
                data-sidebar-panel
                class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col border-r border-gray-800/80 bg-gray-900/95 px-5 py-6 shadow-2xl shadow-black/30 backdrop-blur transition-transform duration-300 lg:translate-x-0"
            >
                <div class="flex items-center justify-between border-b border-gray-800 pb-5">
                    <div>
                        <p class="text-xs uppercase tracking-[0.35em] text-gray-500">CRM Template</p>
                        <h1 class="mt-2 text-2xl font-semibold text-white">AXR Company</h1>
                    </div>
                    <button
                        type="button"
                        class="rounded-full border border-gray-700 p-2 text-gray-300 transition hover:border-gray-500 hover:text-white lg:hidden"
                        data-sidebar-close
                    >
                        <span class="sr-only">Close menu</span>
                        <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                            <path d="M6 6l8 8M14 6l-8 8" stroke-linecap="round" stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>

                <nav class="mt-6 flex-1 space-y-2">
                    <a
                        href="{{ route('dashboard') }}"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('dashboard') ? 'bg-gray-100 text-gray-950 shadow-lg shadow-black/20' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl {{ request()->routeIs('dashboard') ? 'bg-gray-950 text-white' : 'bg-gray-800 text-gray-300' }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M3 10.75L10 4l7 6.75V17a1 1 0 0 1-1 1h-3.5v-4.5h-5V18H4a1 1 0 0 1-1-1v-6.25Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>Dashboard</span>
                    </a>

                    <a
                        href="{{ route('users.index') }}"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('users.*') ? 'bg-gray-100 text-gray-950 shadow-lg shadow-black/20' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl {{ request()->routeIs('users.*') ? 'bg-gray-950 text-white' : 'bg-gray-800 text-gray-300' }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M4 15.5a3.5 3.5 0 0 1 3.5-3.5h5A3.5 3.5 0 0 1 16 15.5V17H4v-1.5ZM10 10a3 3 0 1 0 0-6 3 3 0 0 0 0 6Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>User</span>
                    </a>

                    <a
                        href="{{ route('files.index') }}"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('files.*') ? 'bg-gray-100 text-gray-950 shadow-lg shadow-black/20' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl {{ request()->routeIs('files.*') ? 'bg-gray-950 text-white' : 'bg-gray-800 text-gray-300' }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                <path d="M3 5.5A1.5 1.5 0 0 1 4.5 4h4l1.2 1.8a1 1 0 0 0 .83.45H15.5A1.5 1.5 0 0 1 17 7.75V15.5A1.5 1.5 0 0 1 15.5 17h-11A1.5 1.5 0 0 1 3 15.5v-10Z" stroke-linecap="round" stroke-linejoin="round" />
                            </svg>
                        </span>
                        <span>File Manager</span>
                    </a>

                    <a
                        href="{{ route('calendar.index') }}"
                        class="flex items-center gap-3 rounded-2xl px-4 py-3 text-sm font-medium transition {{ request()->routeIs('calendar.*') ? 'bg-gray-100 text-gray-950 shadow-lg shadow-black/20' : 'text-gray-300 hover:bg-gray-800 hover:text-white' }}"
                    >
                        <span class="inline-flex h-9 w-9 items-center justify-center rounded-xl {{ request()->routeIs('calendar.*') ? 'bg-gray-950 text-white' : 'bg-gray-800 text-gray-300' }}">
                            <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                <rect x="3" y="4.5" width="14" height="12.5" rx="2" stroke-linecap="round" stroke-linejoin="round"/>
                                <path d="M7 2.5v4M13 2.5v4M3 8.5h14" stroke-linecap="round" stroke-linejoin="round"/>
                            </svg>
                        </span>
                        <span>Calendar</span>
                    </a>
                </nav>

                <div class="rounded-2xl border border-gray-800 bg-gray-950/70 p-4">
                    <p class="text-xs uppercase tracking-[0.3em] text-gray-500">Signed in</p>
                    <p class="mt-2 font-medium text-white">{{ auth()->user()->name }}</p>
                    <p class="text-sm text-gray-400">{{ auth()->user()->email }}</p>

                    <form action="{{ route('logout') }}" method="POST" class="mt-4">
                        @csrf
                        <button
                            type="submit"
                            class="inline-flex w-full items-center justify-center rounded-xl border border-gray-700 px-4 py-2.5 text-sm font-medium text-gray-200 transition hover:border-gray-500 hover:bg-gray-800 hover:text-white"
                        >
                            Logout
                        </button>
                    </form>
                </div>
            </aside>

            <div class="lg:pl-72">
                <header class="sticky top-0 z-20 border-b border-gray-800/80 bg-gray-950/75 backdrop-blur">
                    <div class="flex items-center justify-between px-4 py-4 sm:px-6 lg:px-8">
                        <div class="flex items-center gap-3">
                            <button
                                type="button"
                                class="inline-flex rounded-xl border border-gray-700 p-2 text-gray-300 transition hover:border-gray-500 hover:text-white lg:hidden"
                                data-sidebar-open
                            >
                                <span class="sr-only">Open menu</span>
                                <svg class="h-5 w-5" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <path d="M3 5h14M3 10h14M3 15h14" stroke-linecap="round" stroke-linejoin="round" />
                                </svg>
                            </button>
                            <div>
                                <p class="text-xs uppercase tracking-[0.3em] text-gray-500">AXR Company</p>
                                <h2 class="text-lg font-semibold text-white">{{ $heading ?? 'Dashboard' }}</h2>
                            </div>
                        </div>
                        <div class="hidden items-center gap-3 text-sm text-gray-400 sm:flex">
                            <form action="{{ route('search') }}" method="GET" class="flex items-center gap-2 rounded-2xl border border-gray-700 bg-gray-950/70 px-3 py-2">
                                <svg class="h-4 w-4 text-gray-400" viewBox="0 0 20 20" fill="none" stroke="currentColor" stroke-width="1.5">
                                    <circle cx="8.5" cy="8.5" r="5.5" stroke-linecap="round" stroke-linejoin="round"/>
                                    <path d="M13 13l4 4" stroke-linecap="round" stroke-linejoin="round"/>
                                </svg>
                                <input
                                    type="search"
                                    name="q"
                                    value="{{ request('q') }}"
                                    placeholder="Global search"
                                    class="w-44 bg-transparent text-sm text-white placeholder:text-gray-500 focus:outline-none"
                                />
                            </form>
                            <span class="rounded-full border border-emerald-500/30 bg-emerald-500/10 px-3 py-1 text-emerald-300">System online</span>
                            <span>{{ now()->format('M d, Y') }}</span>
                        </div>
                    </div>
                </header>

                <main class="px-4 py-6 sm:px-6 lg:px-8">
                    @if (session('status'))
                        <div class="mb-6 rounded-2xl border border-emerald-500/30 bg-emerald-500/10 px-4 py-3 text-sm text-emerald-200">
                            {{ session('status') }}
                        </div>
                    @endif

                    {{ $slot }}
                </main>
            </div>
        </div>

        <script>
            document.querySelectorAll('[data-sidebar-root]').forEach((root) => {
                const panel = root.querySelector('[data-sidebar-panel]');
                const overlay = root.querySelector('[data-sidebar-overlay]');
                const openButton = root.querySelector('[data-sidebar-open]');
                const closeButton = root.querySelector('[data-sidebar-close]');

                if (!panel || !overlay || !openButton || !closeButton) {
                    return;
                }

                const setOpen = (isOpen) => {
                    panel.classList.toggle('-translate-x-full', !isOpen);
                    panel.classList.toggle('translate-x-0', isOpen);
                    overlay.classList.toggle('hidden', !isOpen);
                    document.body.classList.toggle('overflow-hidden', isOpen);
                };

                openButton.addEventListener('click', () => setOpen(true));
                closeButton.addEventListener('click', () => setOpen(false));
                overlay.addEventListener('click', () => setOpen(false));

                window.addEventListener('resize', () => {
                    if (window.innerWidth >= 1024) {
                        setOpen(false);
                    }
                });
            });
        </script>

        @stack('scripts')
    </body>
</html>