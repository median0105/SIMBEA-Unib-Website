<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $title ?? config('app.name', 'SIMBEST') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen">
    @php
        $user = auth()->user();
        $navItems = [
            ['label' => 'Beranda', 'route' => 'dashboard', 'show' => true],
            ['label' => $user?->role === 'universitas' ? 'Akun' : 'Profil', 'route' => $user?->role === 'universitas' ? 'criteria.index' : 'profile.edit', 'show' => true],
            ['label' => 'Penerima beasiswa', 'route' => 'students.index', 'show' => true],
            ['label' => 'Evaluasi', 'route' => 'evaluations.index', 'show' => true],
            ['label' => 'Beasiswa', 'route' => $user?->role === 'universitas' ? 'periods.index' : 'reports.index', 'show' => $user?->role !== 'wd3'],
            ['label' => $user?->role === 'wd3' ? 'Laporan Kelayakan' : 'Laporan Kelayakan', 'route' => $user?->role === 'wd3' ? 'approvals.index' : 'reports.index', 'show' => true],
        ];
    @endphp
    <div class="sim-shell">
        @auth
            <div class="px-3 py-3 md:px-5 lg:hidden">
            <div class="mb-3 flex flex-wrap gap-2">
                @foreach ($navItems as $item)
                    @if ($item['show'])
                        <a href="{{ route($item['route']) }}" class="sim-sidebar px-3 py-2 text-xs font-semibold text-white">{{ $item['label'] }}</a>
                    @endif
                @endforeach
            </div>
            </div>
        @endauth

        <div class="min-h-screen overflow-x-auto border border-[#242424] bg-[#1f1f1f] md:m-5">
            <div class="grid lg:grid-cols-[170px_1fr]">
                @auth
                    <aside class="sim-sidebar hidden lg:block">
                        <div class="border-b border-white/30 px-4 py-5 text-center">
                            <x-application-logo class="mx-auto h-16 w-16 rounded-full bg-white p-1" />
                            <p class="mt-3 text-[28px] font-bold tracking-tight">SIMBEA</p>
                        </div>
                        <nav class="pt-2">
                            @foreach ($navItems as $item)
                                @if ($item['show'])
                                    <a href="{{ route($item['route']) }}" class="sim-sidebar-link {{ request()->routeIs($item['route']) ? 'sim-sidebar-link-active' : '' }}">
                                        {{ $item['label'] }}
                                    </a>
                                @endif
                            @endforeach
                            <a href="{{ route('docs.system') }}" class="sim-sidebar-link">Pengaturan</a>
                        </nav>
                    </aside>
                @endauth

                <main class="min-w-0">
                    <div class="sim-topbar flex items-center justify-between gap-4">
                        <div class="text-sm font-semibold text-[#222]">
                            Tahun Pelajaran {{ now()->year }}/{{ now()->year + 1 }} ({{ now()->month >= 7 ? 'ganjil' : 'genap' }})
                        </div>
                        @auth
                            <div class="flex items-center gap-4">
                                <form method="POST" action="{{ route('logout') }}">
                                    @csrf
                                    <button type="submit" class="btn-secondary">Logout</button>
                                </form>
                                <div class="hidden text-right md:block">
                                    <p class="text-xs font-semibold text-[#333]">{{ auth()->user()->name }}</p>
                                    <p class="text-[11px] uppercase text-[#666]">{{ auth()->user()->role }}</p>
                                </div>
                                <div class="h-10 w-10 rounded-full bg-[#dedede]"></div>
                            </div>
                        @endauth
                    </div>

                    <div class="sim-content overflow-x-auto">
            @if (session('status'))
                <div class="mb-4 border border-[#c8d5ff] bg-[#eef3ff] px-4 py-3 text-sm text-[#2341b1]">
                    {{ session('status') }}
                </div>
            @endif

            @if ($errors->any())
                <div class="mb-4 border border-[#ffc0c0] bg-[#fff0f0] px-4 py-3 text-sm text-[#ad2222]">
                    {{ $errors->first() }}
                </div>
            @endif

            @isset($header)
                <div class="sim-section mb-5">
                    {{ $header }}
                </div>
            @endisset

            @isset($slot)
                {{ $slot }}
            @endisset

            @yield('content')
                    </div>
                </main>
            </div>
        </div>
    </div>
</body>
</html>
