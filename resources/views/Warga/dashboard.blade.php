@extends('layouts.app')

@section('content')
<div class="bg-white rounded-3xl border border-slate-200 p-6">
    <h1 class="text-xl font-bold">Dashboard Warga</h1>
    <p class="text-sm text-slate-500 mt-1">Ringkasan aktivitas & laporan kamu.</p>

    <div class="mt-6 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-2xl bg-emerald-50 p-4">
            <div class="text-sm text-slate-600">Total Laporan</div>
            <div class="text-2xl font-bold mt-1">0</div>
        </div>
        <div class="rounded-2xl bg-amber-50 p-4">
            <div class="text-sm text-slate-600">Diproses</div>
            <div class="text-2xl font-bold mt-1">0</div>
        </div>
        <div class="rounded-2xl bg-sky-50 p-4">
            <div class="text-sm text-slate-600">Selesai</div>
            <div class="text-2xl font-bold mt-1">0</div>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 md:grid-cols-2 gap-6">
    <div class="bg-white rounded-3xl border border-slate-200 p-6">
        <h3 class="font-semibold">Aksi Cepat</h3>
        <div class="mt-4 flex gap-3">
            <a class="px-4 py-2 rounded-2xl bg-emerald-700 text-white font-semibold hover:bg-emerald-800" href="#">
                Buat Laporan
            </a>
            <a class="px-4 py-2 rounded-2xl bg-slate-100 font-semibold hover:bg-slate-200" href="#">
                Riwayat
            </a>
        </div>
    </div>

    <div class="bg-white rounded-3xl border border-slate-200 p-6">
        <h3 class="font-semibold">Laporan Terbaru</h3>
        <div class="mt-4 text-sm text-slate-500">Belum ada laporan.</div>
    </div>
</div>
@endsection
