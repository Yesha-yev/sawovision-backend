@props(['title' => ''])

@php
    $user = auth()->user();
    $isAdmin = $user->role === 'admin';

    $iconGrid = 'M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z';
    $iconClock = 'M12 6v6h4.5m4.5 0a9 9 0 11-18 0 9 9 0 0118 0z';
    $iconDoc = 'M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m0 12.75h7.5m-7.5 3H12M10.5 2.25H5.625c-.621 0-1.125.504-1.125 1.125v17.25c0 .621.504 1.125 1.125 1.125h12.75c.621 0 1.125-.504 1.125-1.125V11.25a9 9 0 00-9-9z';
    $iconUser = 'M17.982 18.725A7.488 7.488 0 0012 15.75a7.488 7.488 0 00-5.982 2.975m11.963 0a9 9 0 10-11.963 0m11.963 0A8.966 8.966 0 0112 21a8.966 8.966 0 01-5.982-2.275M15 9.75a3 3 0 11-6 0 3 3 0 016 0z';
    $iconUsers = 'M18 18.72a9.094 9.094 0 003.741-.479 3 3 0 00-4.682-2.72m.94 3.198l.001.031c0 .225-.012.447-.037.666A11.944 11.944 0 0112 21c-2.17 0-4.207-.576-5.963-1.584A6.062 6.062 0 016 18.719m12 0a5.971 5.971 0 00-.941-3.197m0 0A5.995 5.995 0 0012 12.75a5.995 5.995 0 00-5.058 2.772m0 0a3 3 0 00-4.681 2.72 8.986 8.986 0 003.74.477m.94-3.197a5.971 5.971 0 00-.94 3.197M15 6.75a3 3 0 11-6 0 3 3 0 016 0zm6 3a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0zm-13.5 0a2.25 2.25 0 11-4.5 0 2.25 2.25 0 014.5 0z';

    $menus = $isAdmin
        ? [
            ['label' => 'Dashboard', 'href' => route('admin.dashboard'), 'active' => request()->routeIs('admin.dashboard'), 'icon' => $iconGrid],
            ['label' => 'Kelola Akun Petani', 'href' => route('admin.petani.index'), 'active' => request()->routeIs('admin.petani.*'), 'icon' => $iconUsers],
            ['label' => 'Hasil Klasifikasi', 'href' => route('admin.hasil.index'), 'active' => request()->routeIs('admin.hasil.*'), 'icon' => $iconClock],
            ['label' => 'Kelola Artikel', 'href' => route('admin.artikel.index'), 'active' => request()->routeIs('admin.artikel.*') || request()->routeIs('artikel.show'), 'icon' => $iconDoc],
        ]
        : [
            ['label' => 'Klasifikasi Penyakit', 'href' => route('klasifikasi.create'), 'active' => request()->routeIs('klasifikasi.*'), 'icon' => $iconGrid],
            ['label' => 'Riwayat Penyakit', 'href' => route('riwayat.index'), 'active' => request()->routeIs('riwayat.*'), 'icon' => $iconClock],
            ['label' => 'Artikel Edukasi', 'href' => route('artikel.index'), 'active' => request()->routeIs('artikel.*'), 'icon' => $iconDoc],
            ['label' => 'Akun Saya', 'href' => route('akun.show'), 'active' => request()->routeIs('akun.*'), 'icon' => $iconUser],
        ];
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' - ' : '' }}SawoVision</title>

    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700&display=swap" rel="stylesheet" />

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased bg-[#EAEAEA] text-gray-800">
    <div class="p-3 md:p-6 min-h-screen">
        <div class="mx-auto max-w-[1280px] md:h-[calc(100vh-3rem)] flex flex-col md:flex-row gap-4 md:gap-6">

            <aside x-data="{ menu: false }" class="bg-white rounded-3xl p-4 md:p-6 md:w-72 md:shrink-0 flex flex-col">
                <div class="flex items-center justify-between">
                    <div class="text-xl font-bold text-[#0E3B21]">🌱 SawoVision</div>

                    <button type="button" @click="menu = !menu" class="md:hidden p-2 rounded-lg text-gray-600 hover:bg-gray-100" aria-label="Buka menu">
                        <svg class="w-6 h-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                        </svg>
                    </button>
                </div>

                <div class="hidden md:flex flex-col flex-1 min-h-0" :class="{ '!flex': menu }">
                    <nav class="mt-6 space-y-2 flex-1">
                        @foreach ($menus as $menu)
                            <a href="{{ $menu['href'] }}"
                               class="flex items-center gap-3 px-4 py-3 rounded-2xl text-sm font-medium transition
                                      {{ $menu['active'] ? 'bg-[#0E3B21] text-white shadow-md' : 'text-gray-600 hover:bg-gray-100' }}">
                                <svg class="w-5 h-5 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="{{ $menu['icon'] }}" />
                                </svg>
                                <span>{{ $menu['label'] }}</span>
                            </a>
                        @endforeach
                    </nav>

                    <div class="mt-6 pt-4 border-t border-gray-100">
                        <div class="px-2 mb-3">
                            <div class="text-sm font-semibold text-gray-800 truncate">{{ $user->name }}</div>
                            <div class="text-xs text-gray-500">{{ $isAdmin ? 'Admin' : 'Petani' }}</div>
                        </div>

                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button type="submit" class="w-full text-left px-4 py-2 rounded-xl text-sm text-red-600 hover:bg-red-50">
                                Keluar
                            </button>
                        </form>
                    </div>
                </div>
            </aside>

            <main class="flex-1 min-w-0 min-h-0 flex flex-col gap-4 md:gap-6">
                <div>
                    <span class="inline-block bg-[#0E3B21] text-white text-sm md:text-base font-semibold px-5 py-2 rounded-full shadow-md">
                        {{ $title }}
                    </span>
                </div>

                <div class="flex-1 min-h-0 rounded-3xl p-4 md:p-8 md:overflow-y-auto bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#BAC3B9] via-[#DCE6DA] to-[#EEF3ED]">
                    @if (session('success'))
                        <div class="mb-4 rounded-xl bg-green-100 text-green-800 px-4 py-3 text-sm">{{ session('success') }}</div>
                    @endif
                    @if (session('error'))
                        <div class="mb-4 rounded-xl bg-red-100 text-red-800 px-4 py-3 text-sm">{{ session('error') }}</div>
                    @endif

                    {{ $slot }}
                </div>
            </main>
        </div>
    </div>
</body>
</html>
