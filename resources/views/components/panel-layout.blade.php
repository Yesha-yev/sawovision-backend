@props(['title' => ''])

@php
    $user = auth()->user();
    $isAdmin = $user && $user->role === 'admin';

    $iconGrid = 'M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z';
    $iconClock = 'M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z';
    $iconDoc = 'M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z';
    $iconUser = 'M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z';
    $iconUsers = 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z';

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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ $title ? $title.' - ' : '' }}SawoVision</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-[#EAEAEA] font-sans text-slate-800 antialiased min-h-screen p-3 sm:p-4 md:p-6 flex items-center justify-center">

    <!-- Container Utama App Layout (ditambah x-data untuk kontrol sidebar mobile) -->
    <div x-data="{ sidebarOpen: false }" class="w-full max-w-[1280px] min-h-[calc(100vh-1.5rem)] lg:h-[calc(100vh-3rem)] flex flex-col lg:flex-row gap-4 lg:gap-6 relative">

        <!-- Backdrop Gelap untuk Mobile saat Sidebar Terbuka -->
        <div x-show="sidebarOpen" x-cloak
             @click="sidebarOpen = false"
             class="fixed inset-0 bg-slate-900/50 backdrop-blur-xs z-40 lg:hidden transition-opacity">
        </div>

        <!-- ================= SIDEBAR KIRI (Drawer di HP, Tetap di Laptop) ================= -->
        <aside :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"
               class="fixed inset-y-3 left-3 z-50 w-72 bg-white rounded-3xl p-6 flex flex-col justify-between shadow-xl lg:shadow-sm border border-slate-200/60 shrink-0 transition-transform duration-300 ease-in-out lg:static lg:inset-auto">
            <div>
                <!-- Logo SawoVision + Tombol Tutup di Mobile -->
                <div class="flex items-center justify-between mb-8 lg:mb-10 px-2">
                    <div class="flex items-center gap-3">
                        <div class="w-9 h-9 bg-emerald-800 rounded-xl flex items-center justify-center text-white font-bold text-lg shadow-sm overflow-hidden shrink-0">
                            <img src="{{ asset('images/logo-sawovision.jpeg') }}" alt="Logo SawoVision" class="w-9 h-9 rounded-xl object-contain shrink-0">
                        </div>
                        <span class="text-xl font-extrabold tracking-tight text-slate-900">
                            Sawo<span class="text-emerald-700 underline underline-offset-4 decoration-2">Vision</span>
                        </span>
                    </div>

                    <!-- Tombol X (Tutup Sidebar di HP) -->
                    <button type="button" @click="sidebarOpen = false" class="lg:hidden p-1.5 rounded-xl text-slate-400 hover:text-slate-700 hover:bg-slate-100">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <!-- Navigasi Menu -->
                <nav class="space-y-2">
                    @foreach ($menus as $m)
                        <a href="{{ $m['href'] }}"
                           class="flex items-center gap-3 px-4 py-3 font-medium text-sm rounded-2xl transition-all duration-200 {{ $m['active'] ? 'bg-[#0E3B21] text-white shadow-md' : 'text-slate-600 hover:bg-slate-100' }}">
                            <svg class="w-5 h-5 {{ $m['active'] ? 'text-emerald-300' : 'text-slate-400' }}" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="{{ $m['icon'] }}"></path>
                            </svg>
                            <span>{{ $m['label'] }}</span>
                        </a>
                    @endforeach
                </nav>
            </div>

            <!-- Profile & Logout -->
            <div class="space-y-4 pt-4 border-t border-slate-100">
                <div class="flex items-center gap-3 px-2">
                    <div class="w-10 h-10 rounded-full bg-slate-900 flex items-center justify-center text-white border-2 border-slate-200 shrink-0">
                        <svg class="w-6 h-6" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z" clip-rule="evenodd"></path>
                        </svg>
                    </div>
                    <div class="min-w-0 flex-1">
                        <h4 class="text-sm font-bold text-slate-800 leading-tight truncate">
                            {{ $user->name ?? 'Anjelia Dwi Cahyani' }}
                        </h4>
                        <p class="text-xs text-slate-400 font-medium">{{ $isAdmin ? 'Admin' : 'Petani' }}</p>
                    </div>
                </div>

                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full flex items-center gap-3 px-2 py-2 text-slate-600 hover:text-red-600 font-medium text-sm transition cursor-pointer">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                        </svg>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </aside>

        <!-- ================= KONTEN UTAMA KANAN ================= -->
        <main class="flex-1 flex flex-col gap-4 min-w-0 lg:overflow-hidden">

            <!-- Header Top Bar -->
            <header class="w-full flex items-center gap-3">
                <!-- Tombol Hamburger Menu (Hanya muncul di HP/Tablet < 1024px) -->
                <button type="button" @click="sidebarOpen = true"
                        class="lg:hidden bg-white text-slate-800 p-3.5 rounded-2xl shadow-sm border border-slate-200/70 hover:bg-slate-50 active:scale-95 transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>

                <!-- Pill Judul Halaman -->
                <div class="bg-[#0E3B21] text-white px-5 sm:px-6 py-3 sm:py-3.5 rounded-3xl inline-block shadow-md">
                    <h1 class="text-sm sm:text-base font-semibold tracking-wide">{{ $title ?? 'SawoVision' }}</h1>
                </div>
            </header>

            <!-- Box Area Konten Utama -->
            <div class="flex-1 bg-[radial-gradient(ellipse_at_top,_var(--tw-gradient-stops))] from-[#BAC3B9] via-[#DCE6DA] to-[#EEF3ED] rounded-3xl p-4 sm:p-6 md:p-8 flex flex-col gap-5 shadow-sm relative lg:overflow-y-auto border border-white/60">
                {{ $slot }}
            </div>
        </main>

    </div>

</body>

</html>
