<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}"
    x-data="{ sidebarOpen: false, dark: localStorage.getItem('theme') === 'dark' }"
    :class="{ 'dark': dark }"
    x-init="$watch('dark', val => localStorage.setItem('theme', val ? 'dark' : 'light'))">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class',
            theme: { extend: { fontFamily: { sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui'] } } }
        }
    </script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
        body { font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif; }
    </style>
</head>
<body class="bg-zinc-50 dark:bg-zinc-950 text-zinc-900 dark:text-zinc-100 antialiased">

    {{-- Mobile backdrop --}}
    <div x-show="sidebarOpen" x-cloak @click="sidebarOpen = false"
        class="fixed inset-0 z-20 bg-black/50 lg:hidden"></div>

    {{--
        SIDEBAR — never uses x-show.
        Alpine's x-show injects display:none as an inline style which overrides Tailwind's
        responsive lg: classes. Instead we keep the sidebar always rendered and control
        visibility with CSS transforms only:
          Mobile default : -translate-x-full  (hidden, off-screen left)
          Mobile open    : translate-x-0       (slid in via Alpine :class binding)
          Desktop always : lg:translate-x-0    (CSS class wins, always visible)
    --}}
    <aside
        class="fixed inset-y-0 left-0 z-30 flex w-64 flex-col
               bg-white dark:bg-zinc-900 border-r border-zinc-200 dark:border-zinc-800
               -translate-x-full lg:translate-x-0
               transition-transform duration-200 ease-in-out"
        :class="sidebarOpen ? 'translate-x-0' : ''">

        {{-- Logo --}}
        <div class="flex h-16 shrink-0 items-center px-6 border-b border-zinc-200 dark:border-zinc-800">
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <svg class="h-6 w-6 text-zinc-900 dark:text-white" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="text-base font-semibold text-zinc-900 dark:text-white">
                    {{ config('app.name', 'Laravel') }}
                </span>
            </a>
        </div>

        {{-- Navigation --}}
        <nav class="flex flex-1 flex-col overflow-y-auto px-3 py-4">
            <div class="flex flex-col gap-1">
                <a href="{{ route('dashboard') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors
                           {{ request()->routeIs('dashboard')
                               ? 'bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100'
                               : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <rect x="3" y="3" width="7" height="7" rx="1"/><rect x="14" y="3" width="7" height="7" rx="1"/>
                        <rect x="3" y="14" width="7" height="7" rx="1"/><rect x="14" y="14" width="7" height="7" rx="1"/>
                    </svg>
                    Dashboard
                </a>
            </div>

            <div class="mt-auto flex flex-col gap-1 border-t border-zinc-200 dark:border-zinc-800 pt-3">
                <a href="{{ route('profile.edit') }}"
                    class="flex items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium transition-colors
                           {{ request()->routeIs('profile.*')
                               ? 'bg-zinc-100 dark:bg-zinc-800 text-zinc-900 dark:text-zinc-100'
                               : 'text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 hover:text-zinc-900 dark:hover:text-zinc-100' }}">
                    <svg class="h-4 w-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12.22 2h-.44a2 2 0 0 0-2 2v.18a2 2 0 0 1-1 1.73l-.43.25a2 2 0 0 1-2 0l-.15-.08a2 2 0 0 0-2.73.73l-.22.38a2 2 0 0 0 .73 2.73l.15.1a2 2 0 0 1 1 1.72v.51a2 2 0 0 1-1 1.74l-.15.09a2 2 0 0 0-.73 2.73l.22.38a2 2 0 0 0 2.73.73l.15-.08a2 2 0 0 1 2 0l.43.25a2 2 0 0 1 1 1.73V20a2 2 0 0 0 2 2h.44a2 2 0 0 0 2-2v-.18a2 2 0 0 1 1-1.73l.43-.25a2 2 0 0 1 2 0l.15.08a2 2 0 0 0 2.73-.73l.22-.39a2 2 0 0 0-.73-2.73l-.15-.08a2 2 0 0 1-1-1.74v-.5a2 2 0 0 1 1-1.74l.15-.09a2 2 0 0 0 .73-2.73l-.22-.38a2 2 0 0 0-2.73-.73l-.15.08a2 2 0 0 1-2 0l-.43-.25a2 2 0 0 1-1-1.73V4a2 2 0 0 0-2-2z"/>
                        <circle cx="12" cy="12" r="3"/>
                    </svg>
                    Settings
                </a>
            </div>
        </nav>

        {{-- User menu --}}
        <div class="relative border-t border-zinc-200 dark:border-zinc-800 p-3" x-data="{ open: false }">
            <button @click="open = !open"
                    class="flex w-full items-center gap-3 rounded-lg px-3 py-2 text-sm font-medium
                           text-zinc-700 dark:text-zinc-300 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                <span class="flex h-7 w-7 shrink-0 items-center justify-center rounded-full
                             bg-zinc-200 dark:bg-zinc-700 text-xs font-semibold text-zinc-700 dark:text-zinc-300">
                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                </span>
                <div class="flex min-w-0 flex-1 flex-col text-left">
                    <span class="truncate text-sm font-medium text-zinc-900 dark:text-zinc-100">{{ Auth::user()->name }}</span>
                    <span class="truncate text-xs text-zinc-500 dark:text-zinc-400">{{ Auth::user()->email }}</span>
                </div>
                <svg class="h-4 w-4 shrink-0 text-zinc-400 transition-transform duration-150"
                     :class="open ? 'rotate-180' : ''"
                     viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <path d="m6 9 6 6 6-6"/>
                </svg>
            </button>

            {{-- Dropdown — opens upward --}}
            <div x-show="open" x-cloak @click.outside="open = false"
                 x-transition:enter="transition ease-out duration-100"
                 x-transition:enter-start="opacity-0 scale-95"
                 x-transition:enter-end="opacity-100 scale-100"
                 x-transition:leave="transition ease-in duration-75"
                 x-transition:leave-start="opacity-100 scale-100"
                 x-transition:leave-end="opacity-0 scale-95"
                 class="absolute bottom-full left-3 right-3 mb-1 rounded-lg
                        border border-zinc-200 dark:border-zinc-700
                        bg-white dark:bg-zinc-900 shadow-lg py-1 z-50">
                <a href="{{ route('profile.edit') }}"
                   class="flex items-center gap-2 px-3 py-2 text-sm text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="8" r="4"/><path d="M4 20c0-4 3.6-7 8-7s8 3 8 7"/>
                    </svg>
                    Account settings
                </a>
                <button @click="dark = !dark; open = false"
                        class="flex w-full items-center gap-2 px-3 py-2 text-sm text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                    <svg x-show="!dark" class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <circle cx="12" cy="12" r="4"/>
                        <path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M6.34 17.66l-1.41 1.41M19.07 4.93l-1.41 1.41"/>
                    </svg>
                    <svg x-show="dark" x-cloak class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/>
                    </svg>
                    <span x-text="dark ? 'Light mode' : 'Dark mode'"></span>
                </button>
                <div class="my-1 h-px bg-zinc-200 dark:bg-zinc-700"></div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit"
                            class="flex w-full items-center gap-2 px-3 py-2 text-sm text-zinc-700 dark:text-zinc-300 hover:bg-zinc-50 dark:hover:bg-zinc-800">
                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                            <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"/>
                            <polyline points="16 17 21 12 16 7"/>
                            <line x1="21" y1="12" x2="9" y2="12"/>
                        </svg>
                        Log out
                    </button>
                </form>
            </div>
        </div>
    </aside>

    {{-- Main content — always offset by sidebar width on desktop --}}
    <div class="lg:pl-64 flex flex-col min-h-screen">
        {{-- Mobile top bar --}}
        <div class="sticky top-0 z-10 flex h-16 items-center gap-4
                    border-b border-zinc-200 dark:border-zinc-800
                    bg-white dark:bg-zinc-900 px-4 lg:hidden">
            <button @click="sidebarOpen = !sidebarOpen"
                    class="rounded-md p-2 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                    <line x1="3" y1="6" x2="21" y2="6"/><line x1="3" y1="12" x2="21" y2="12"/><line x1="3" y1="18" x2="21" y2="18"/>
                </svg>
            </button>
            <a href="{{ route('dashboard') }}" class="flex items-center gap-2">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none">
                    <path d="M12 2L2 7l10 5 10-5-10-5zM2 17l10 5 10-5M2 12l10 5 10-5"
                          stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/>
                </svg>
                <span class="font-semibold">{{ config('app.name', 'Laravel') }}</span>
            </a>
        </div>

        {{-- Page content --}}
        <main class="flex-1 py-8 px-4 sm:px-6 lg:px-8">
            @if (isset($header))
                <div class="mb-6">
                    <h1 class="text-xl font-semibold text-zinc-900 dark:text-zinc-100">{{ $header }}</h1>
                </div>
            @endif

            {{ $slot }}
        </main>
    </div>

</body>
</html>
