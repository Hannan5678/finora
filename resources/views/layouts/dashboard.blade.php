<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Finora') · Finora</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans bg-gray-50">
    @php
        $navItems = [
            ['route' => 'dashboard', 'label' => 'Dashboard', 'emoji' => '🏠'],
            ['route' => 'transactions.index', 'label' => 'Transaksi', 'emoji' => '💸'],
            ['route' => 'categories.index', 'label' => 'Kategori', 'emoji' => '🏷️'],
            ['route' => 'savings.index', 'label' => 'Tabungan', 'emoji' => '🏦'],
            ['route' => 'goals.index', 'label' => 'Goals', 'emoji' => '🎯'],
            ['route' => 'reports.index', 'label' => 'Laporan', 'emoji' => '📊'],
        ];

        if (auth()->user()->isAdmin()) {
            $navItems[] = ['route' => 'admin.dashboard', 'label' => 'Admin', 'emoji' => '👑'];
        }
    @endphp

    <div class="min-h-screen flex">

        {{-- SIDEBAR (desktop) --}}
        <aside class="hidden md:flex md:flex-col w-64 bg-white border-r border-gray-100 fixed h-full">
            <div class="flex items-center gap-2 px-6 h-16 border-b border-gray-50">
                <div class="w-9 h-9 rounded-lg bg-brand-600 flex items-center justify-center text-white font-bold">F</div>
                <span class="text-xl font-bold text-gray-900">Finora</span>
            </div>

            <nav class="flex-1 px-3 py-4 space-y-1">
                @foreach ($navItems as $item)
                    @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])); @endphp
                    <a href="{{ route($item['route']) }}"
                        class="flex items-center gap-3 px-3 py-2.5 rounded-lg text-sm font-medium transition
                        {{ $active ? 'bg-brand-50 text-brand-700' : 'text-gray-600 hover:bg-gray-50' }}">
                        <span>{{ $item['emoji'] }}</span>
                        {{ $item['label'] }}
                    </a>
                @endforeach
            </nav>

            <div class="px-3 py-4 border-t border-gray-50">
                <div class="flex items-center justify-between px-3">
                    <div class="text-sm">
                        <p class="font-medium text-gray-900">{{ auth()->user()->name }}</p>
                        <p class="text-xs text-gray-400">{{ auth()->user()->isAdmin() ? 'Admin' : 'User' }}</p>
                    </div>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-xs text-gray-400 hover:text-red-500">Keluar</button>
                    </form>
                </div>
            </div>
        </aside>

        {{-- KONTEN UTAMA --}}
        <div class="flex-1 md:ml-64 pb-20 md:pb-0">
            <header class="md:hidden flex items-center justify-between px-4 h-14 bg-white border-b border-gray-100 sticky top-0 z-10">
                <div class="flex items-center gap-2">
                    <div class="w-8 h-8 rounded-lg bg-brand-600 flex items-center justify-center text-white font-bold text-sm">F</div>
                    <span class="font-bold text-gray-900">Finora</span>
                </div>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="text-xs text-gray-400">Keluar</button>
                </form>
            </header>

            <main>
                @yield('content')
            </main>
        </div>

        {{-- BOTTOM NAV (mobile) --}}
        <nav class="md:hidden fixed bottom-0 inset-x-0 bg-white border-t border-gray-100 flex justify-around items-center h-16 z-10">
            @foreach ($navItems as $item)
                @php $active = request()->routeIs($item['route']) || request()->routeIs(str_replace('.index', '.*', $item['route'])); @endphp
                <a href="{{ route($item['route']) }}"
                    class="flex flex-col items-center gap-0.5 text-xs {{ $active ? 'text-brand-600' : 'text-gray-400' }}">
                    <span class="text-lg">{{ $item['emoji'] }}</span>
                    {{ $item['label'] }}
                </a>
            @endforeach
        </nav>

    </div>
</body>
</html>