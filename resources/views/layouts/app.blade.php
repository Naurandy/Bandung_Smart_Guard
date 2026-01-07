<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>{{ $title ?? 'Dashboard' }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-slate-50 text-slate-800">
<div class="min-h-screen flex">

    {{-- Sidebar --}}
    <aside class="hidden md:flex w-72 flex-col bg-white border-r border-slate-200">
        <div class="h-16 flex items-center gap-3 px-6 border-b border-slate-200">
            <img src="{{ asset('build/assets/images/logobsg.png') }}" class="w-9 h-9" alt="BSG Logo">
            <div>
                <div class="font-bold leading-tight">Bandung Smart Guard</div>
                <div class="text-xs text-slate-500 leading-tight">Role: {{ auth()->user()->role ?? '-' }}</div>
            </div>
        </div>

        <nav class="p-4 space-y-1">
            <a href="{{ url('/dashboard') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-2xl hover:bg-slate-100">
                 <span>Home</span>
            </a>

            {{-- Menu contoh (nanti bisa kamu sesuaikan per role) --}}
            <a href="#"
               class="flex items-center gap-3 px-3 py-2 rounded-2xl hover:bg-slate-100">
                 <span>Laporan</span>
            </a>

            <a href="{{ route('profile.edit') }}"
               class="flex items-center gap-3 px-3 py-2 rounded-2xl hover:bg-slate-100">
                 <span>Profil</span>
            </a>
        </nav>

        <div class="mt-auto p-4">
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button class="w-full rounded-2xl bg-slate-900 text-white py-2 font-semibold hover:bg-slate-800">
                    Logout
                </button>
            </form>
        </div>
    </aside>

    {{-- Main --}}
    <main class="flex-1">
        {{-- Topbar --}}
        <header class="h-16 bg-white border-b border-slate-200 flex items-center justify-between px-4 md:px-8">
            <div class="md:hidden flex items-center gap-2">
                <img src="{{ asset('build/assets/images/logobsg.png') }}" class="w-8 h-8" alt="BSG Logo">
                <span class="font-semibold">BSG</span>
            </div>

            <div class="flex-1 max-w-xl mx-4">
                <input
                    class="w-full rounded-2xl border border-slate-200 px-4 py-2 focus:outline-none focus:ring-2 focus:ring-emerald-200"
                    placeholder="Cari sesuatu..."
                />
            </div>

            <div class="flex items-center gap-3">
                <div class="text-right hidden sm:block">
                    <div class="text-sm font-semibold">{{ auth()->user()->name ?? 'User' }}</div>
                    <div class="text-xs text-slate-500">{{ auth()->user()->email ?? '' }}</div>
                </div>
                <div class="w-10 h-10 rounded-full bg-emerald-100 flex items-center justify-center font-semibold text-emerald-800">
                    {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                </div>
            </div>
        </header>

        {{-- Page grid --}}
        <div class="p-4 md:p-8 grid grid-cols-1 xl:grid-cols-12 gap-6">
            {{-- Left --}}
            <section class="xl:col-span-8 space-y-6">
                @yield('content')
            </section>

            {{-- Right Panel --}}
            <aside class="xl:col-span-4 space-y-6">
                <div class="bg-white rounded-3xl border border-slate-200 p-6">
                    <div class="flex items-center justify-between">
                        <h3 class="font-semibold">Akun</h3>
                        <a href="{{ route('profile.edit') }}" class="text-sm text-emerald-700 hover:underline">Edit</a>
                    </div>

                    <div class="mt-4 flex items-center gap-3">
                        <div class="w-12 h-12 rounded-full bg-slate-100 flex items-center justify-center font-semibold">
                            {{ strtoupper(substr(auth()->user()->name ?? 'U', 0, 1)) }}
                        </div>
                        <div>
                            <div class="font-semibold">{{ auth()->user()->name ?? 'User' }}</div>
                            <div class="text-xs text-slate-500">{{ auth()->user()->role ?? '-' }}</div>
                        </div>
                    </div>

                    <div class="mt-6 text-sm text-slate-600">
                        <div class="flex justify-between py-2 border-t border-slate-100">
                            <span>Status</span><span class="font-medium text-emerald-700">Active</span>
                        </div>
                        <div class="flex justify-between py-2 border-t border-slate-100">
                            <span>Hari ini</span><span class="font-medium">{{ now()->format('d M Y') }}</span>
                        </div>
                    </div>
                </div>

                <div class="bg-gradient-to-br from-emerald-600 to-teal-600 text-white rounded-3xl p-6">
                    <div class="text-sm opacity-90">Bandung Smart Guard</div>
                    <div class="text-2xl font-bold mt-2">Sistem Laporan & Monitoring</div>
                    <div class="text-sm opacity-90 mt-2">Dashboard disesuaikan per role.</div>
                </div>
            </aside>
        </div>
    </main>
</div>
</body>
</html>
