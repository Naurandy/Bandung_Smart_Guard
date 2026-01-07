<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bandung Smart Guard</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen flex items-center justify-center bg-gradient-to-b from-blue-900 via-blue-900 to-blue-700">

    <div class="w-full max-w-4xl mx-auto px-6">
        <div class="rounded-3xl border border-white/10 bg-white/25 backdrop-blur-md shadow-2xl p-10 text-center">

            {{-- Logo --}}
           <div class="mx-auto mb-6 flex items-center justify-center">
            <div class="h-20 w-20 rounded-2xl bg-white/90 border border-emerald-400/30 flex items-center justify-center">
                <img src="{{ asset('build/assets/images/logobsg.png') }}" alt="Bandung Smart Guard" class="h-14 w-14 object-contain">
            </div>
            </div>


            {{-- Judul --}}
            <h1 class="text-3xl md:text-4xl font-bold text-white">
                Selamat Datang di Bandung Smart Guard
            </h1>

            <p class="mt-3 text-white/70 text-sm md:text-base">
                Sistem keamanan kota berbasis laporan warga dan respons cepat.
            </p>

            {{-- BUTTON LOGIN & REGISTER --}}
            <div class="mt-8 flex items-center justify-center gap-4">
                <a href="{{ route('login') }}"
                   class="px-6 py-3 rounded-xl border border-white/20 text-white hover:bg-blue-900/70 transition">
                    Login
                </a>

                <a href="{{ route('register') }}"
                   class="px-6 py-3 rounded-xl border border-white/20 text-white hover:bg-blue-900/70 transition">
                    Register
                </a>
            </div>

            <div class="mt-8 text-xs text-white/50">
                © Bandung Smart Guard
            </div>

        </div>
    </div>

</body>
</html>
