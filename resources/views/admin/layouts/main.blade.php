<!DOCTYPE html>
<html lang="id" class="h-full">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
    <title>@yield('title')</title>

    <!-- Tailwind CDN -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        primary: {
                            DEFAULT: '#1e40af',
                            50:  '#eff6ff',
                            100: '#dbeafe',
                            200: '#bfdbfe',
                            300: '#93c5fd',
                            400: '#60a5fa',
                            500: '#3b82f6',
                            600: '#2563eb',
                            700: '#1d4ed8',
                            800: '#1e40af',
                            900: '#1e3a8a',
                        }
                    }
                }
            }
        }
    </script>

    <!-- Alpine.js CDN -->
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>

    <!-- Font Inter -->
    <link rel="preconnect" href="https://fonts.gstatic.com"/>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&display=swap" rel="stylesheet"/>
    <style>
        body {
            font-family: 'Inter', system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", sans-serif;
        }

        ::-webkit-scrollbar {
            width: 8px;
            height: 8px;
        }

        ::-webkit-scrollbar-track {
            background: rgba(241, 245, 249, 0.7);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb {
            background: linear-gradient(to bottom, #3b82f6, #1e40af);
            border-radius: 10px;
        }

        ::-webkit-scrollbar-thumb:hover {
            background: linear-gradient(to bottom, #2563eb, #1e3a8a);
        }

        * {
            scrollbar-width: thin;
            scrollbar-color: #3b82f6 rgba(241, 245, 249, 0.7);
        }

        main::-webkit-scrollbar,
        nav::-webkit-scrollbar {
            width: 8px;
        }

        html {
            scroll-behavior: smooth;
        }
    </style>
</head>

<body class="h-full bg-gradient-to-tr from-blue-100 to-indigo-100 text-slate-800">

    <div class="flex h-screen overflow-hidden">

        <!-- SIDEBAR (fixed) -->
        <aside class="hidden md:flex md:flex-col fixed top-0 left-0 h-full w-64 bg-white/70 backdrop-blur-xl border-r border-slate-200 shadow-lg z-20">
            <!-- Brand -->
            <div class="h-16 flex items-center px-6 border-b border-slate-200">
                <span class="text-primary-700 font-semibold text-xl tracking-tight">
                    Panel Admin
                </span>
            </div>

            <!-- Navigasi -->
            <nav class="flex-1 overflow-y-auto p-4 space-y-1 text-sm font-medium">
                <!-- Beranda -->
                <a href="{{ route('admin.home') }}"
                    @class([
                        'flex items-center rounded-xl px-3 py-2 transition',
                        'bg-primary-50 text-primary-800 font-semibold' => Request::routeIs('admin.home'),
                        'hover:bg-primary-50 text-slate-700 hover:text-primary-700' => !Request::routeIs('admin.home'),
                    ])>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6" />
                    </svg>
                    Beranda
                </a>

                <!-- Pengguna -->
                <a href="{{ route('admin.user') }}"
                    @class([
                        'flex items-center rounded-xl px-3 py-2 transition',
                        'bg-primary-50 text-primary-800 font-semibold' => Request::routeIs('admin.user*'),
                        'hover:bg-primary-50 text-slate-700 hover:text-primary-700' => !Request::routeIs('admin.user*'),
                    ])>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    Pengguna
                </a>

                <!-- Paket -->
                <a href="{{ route('admin.package') }}"
                    @class([
                        'flex items-center rounded-xl px-3 py-2 transition',
                        'bg-primary-50 text-primary-800 font-semibold' => Request::routeIs('admin.package*'),
                        'hover:bg-primary-50 text-slate-700 hover:text-primary-700' => !Request::routeIs('admin.package*'),
                    ])>
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M20 13V6a2 2 0 00-2-2h-4l-2-2-2 2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0H4" />
                    </svg>
                    Paket
                </a>

                <!-- Keranjang -->
                <a href="{{ route('admin.cart') }}"
                class="flex items-center rounded-xl px-3 py-2 transition
                        {{ Request::routeIs('admin.cart*')
                            ? 'bg-primary-50 text-primary-800 font-semibold'
                            : 'hover:bg-primary-50 text-slate-700 hover:text-primary-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2 9m2-9l2 9m8-9l2 9m-2-9H7" />
                    </svg>
                    Keranjang
                </a>

                {{-- <!-- Pesanan -->
                <a href="{{ route('admin.order') }}"
                class="flex items-center rounded-xl px-3 py-2 transition
                        {{ Request::routeIs('admin.order*')
                            ? 'bg-primary-50 text-primary-800 font-semibold'
                            : 'hover:bg-primary-50 text-slate-700 hover:text-primary-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M9 7h6M9 11h6M9 15h3M5 5a2 2 0 012-2h10a2 2 0 012 2v14l-4-2-4 2-4-2-4 2V5z" />
                    </svg>
                    Pesanan
                </a>

                <!-- Item Pesanan -->
                <a href="{{ route('admin.orderItem') }}"
                class="flex items-center rounded-xl px-3 py-2 transition
                        {{ Request::routeIs('admin.orderItem*')
                            ? 'bg-primary-50 text-primary-800 font-semibold'
                            : 'hover:bg-primary-50 text-slate-700 hover:text-primary-700' }}">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-2"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                            d="M4 6h16M4 10h16M4 14h10M4 18h6" />
                    </svg>
                    Item Pesanan
                </a> --}}
            </nav>

            <!-- Info Admin -->
            <div class="border-t border-slate-200 p-4 text-sm">
                <div class="flex items-center">
                    <div class="h-10 w-10 rounded-full bg-primary-600 text-white flex items-center justify-center font-semibold">
                        AD
                    </div>
                    <div class="ml-3">
                        <div class="text-slate-800 font-semibold leading-tight">
                            {{ Auth::user()->name ?? 'Admin' }}
                        </div>
                        <div class="text-xs text-slate-500">
                            {{ Auth::user()->email ?? 'admin@example.com' }}
                        </div>
                    </div>
                </div>
            </div>
        </aside>

        <!-- AREA KONTEN (scrollable only this area) -->
        <div class="flex-1 flex flex-col min-w-0 ml-0 md:ml-64">

            <!-- BAR ATAS -->
            <header class="h-16 flex items-center justify-between px-4 md:px-6 bg-white/60 backdrop-blur-xl border-b border-slate-200 shadow-sm sticky top-0 z-10">
                <div class="flex items-center gap-3">
                    <button class="md:hidden inline-flex items-center justify-center rounded-lg border border-slate-300 bg-white/70 p-2 text-slate-700 hover:bg-white" title="Menu">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>

                    <div>
                        <div class="text-slate-900 font-semibold text-sm leading-tight">
                            @yield('page_title')
                        </div>
                        <div class="text-xs text-slate-500 leading-tight">
                            @yield('page_subtitle')
                        </div>
                    </div>
                </div>

                <div class="flex items-center gap-3">
                    <button class="relative inline-flex items-center rounded-xl border border-slate-300 bg-white/70 px-3 py-1.5 text-xs font-medium text-slate-700 hover:bg-white transition" title="Notifikasi">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5"
                                d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6.002 6.002 0 00-4-5.659V4a2 2 0 10-4 0v1.341C8.67 6.165 8 7.388 8 8.75v5.407c0 .538-.214 1.055-.595 1.436L6 17h5" />
                        </svg>
                        <span>3</span>
                    </button>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button class="inline-flex items-center rounded-xl bg-red-600 hover:bg-red-700 text-white text-xs font-semibold px-3 py-1.5 shadow-sm focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            Keluar
                        </button>
                    </form>
                </div>
            </header>

            <!-- KONTEN HALAMAN -->
            <main class="flex-1 overflow-y-auto p-4 md:p-6">
                @yield('content')
            </main>

        </div>
    </div>
</body>
</html>
