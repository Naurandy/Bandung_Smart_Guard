@extends('layouts.app')

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 p-6">
    <h1 class="text-xl font-bold">Dashboard Petugas Keamanan</h1>
    <p class="text-sm text-slate-500 mt-1">Monitoring laporan, patroli, dan tindak lanjut.</p>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-emerald-50 p-4">
            <div class="text-sm text-slate-600">Tugas Aktif</div>
            <div class="text-2xl font-bold mt-1">0</div>
        </div>
        <div class="rounded-2xl bg-amber-50 p-4">
            <div class="text-sm text-slate-600">Prioritas Tinggi</div>
            <div class="text-2xl font-bold mt-1">0</div>
        </div>
        <div class="rounded-2xl bg-sky-50 p-4">
            <div class="text-sm text-slate-600">Selesai Hari Ini</div>
            <div class="text-2xl font-bold mt-1">0</div>
        </div>
    </div>
</div>
@endsection
