<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SawoVision</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-black font-sans antialiased min-h-dvh flex items-center justify-center relative overflow-y-auto overflow-x-hidden py-6 px-4">

    <!-- Latar Belakang Gambar Sawo Asli -->
    <div class="fixed inset-0 bg-cover bg-center z-0 scale-105 filter brightness-90"
         style="background-image: url('{{ asset('images/bg-sawo.png') }}');">
    </div>

    <!-- Overlay Transparan Gelap Soft -->
    <div class="fixed inset-0 bg-black/25 z-0"></div>

    <!-- Card Container Utama (Presisi UI 2 Sisi Glassmorphism) -->
    <div class="relative z-10 w-full max-w-[860px] grid grid-cols-1 md:grid-cols-2 rounded-none overflow-hidden shadow-2xl">

        <!-- Sisi Kiri: Dark Glass -->
        <div class="p-6 sm:p-10 md:p-12 flex flex-col justify-center bg-black/45 backdrop-blur-md text-white border-b border-white/15 md:border-b-0 md:border-r md:border-white/10">
            <h1 class="text-2xl sm:text-3xl md:text-4xl font-extrabold tracking-tight mb-1.5 sm:mb-2">SawoVision</h1>
            <p class="text-emerald-200/90 text-sm sm:text-base md:text-lg font-normal mb-4 sm:mb-8">The best app for your plants</p>

            <p class="text-xs sm:text-sm text-gray-300 leading-relaxed font-light">
                Sistem cerdas identifikasi penyakit buah dan daun sawo beserta rekomendasi penanganannya untuk mendukung produktivitas petani
            </p>
        </div>

        <!-- Sisi Kanan: Light Frosted Glass (Form Login) -->
        <div class="p-6 sm:p-10 md:p-12 flex flex-col justify-center bg-white/20 backdrop-blur-2xl md:border-l md:border-white/20 shadow-inner">
            <h2 class="text-2xl sm:text-3xl font-extrabold text-white mb-6 sm:mb-8">Login</h2>

            <!-- Notifikasi Session Status / Error -->
            @if (session('status'))
                <div class="mb-4 text-xs text-emerald-300">
                    {{ session('status') }}
                </div>
            @endif
            @if ($errors->any())
                <div class="mb-4 text-xs text-red-300 space-y-1">
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form method="POST" action="{{ route('login') }}" class="space-y-5 sm:space-y-6">
                @csrf

                <!-- Input Username -->
                <div class="flex flex-col">
                    <label for="username" class="text-gray-200 text-xs sm:text-sm font-normal mb-1.5 sm:mb-2">Username</label>
                    <input id="username" type="text" name="username" value="{{ old('username') }}" required autofocus autocapitalize="none" autocorrect="off" spellcheck="false"
                        class="w-full bg-transparent border-b border-white/80 text-white focus:outline-none focus:border-white pb-1.5 text-sm transition-all" />
                </div>

                <!-- Input Password -->
                <div class="flex flex-col">
                    <label for="password" class="text-gray-200 text-xs sm:text-sm font-normal mb-1.5 sm:mb-2">Password</label>
                    <input id="password" type="password" name="password" required
                        class="w-full bg-transparent border-b border-white/80 text-white focus:outline-none focus:border-white pb-1.5 text-sm transition-all" />
                </div>

                <!-- Tombol Login (Hijau Tua Oval Presisi) -->
                <div class="pt-4 sm:pt-6 flex justify-center">
                    <button type="submit"
                        class="w-full sm:max-w-[220px] py-2.5 bg-[#173822] hover:bg-[#1f4a2d] active:scale-95 text-white font-medium text-sm rounded-full shadow-lg transition-all duration-200 text-center cursor-pointer">
                        Login
                    </button>
                </div>
            </form>
        </div>

    </div>

</body>
</html>
