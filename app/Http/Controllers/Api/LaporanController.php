<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Laporan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $user = $request->user();
        $role = $user->role; // enum: Warga, RT, Petugas Keamanan, Pihak Berwajib

        $q = Laporan::query()->latest();

        if ($role === 'Warga') {
            $q->where('warga_user_id', $user->id);

        } elseif ($role === 'RT') {
            // RT lihat semua laporan warga (atau bisa difilter nanti)
            // biarkan seperti ini dulu sesuai kode kamu

        } elseif ($role === 'Petugas Keamanan') {
            $q->whereNotNull('laporan_rt');

        } elseif ($role === 'Pihak Berwajib') {
            $q->whereNotNull('laporan_petugas');

        } else {
            return response()->json(['message' => 'Role tidak dikenali'], 403);
        }

        return response()->json(['data' => $q->get()]);
    }

    public function store(Request $request)
    {
        $user = $request->user();
        if ($user->role !== 'Warga') {
            return response()->json(['message' => 'Hanya warga yang dapat membuat laporan awal'], 403);
        }

        $exists = Laporan::where('warga_user_id', $user->id)->where('status', 'pending')->exists();
        if ($exists) {
            throw ValidationException::withMessages([
                'laporan' => 'Anda sudah memiliki laporan yang masih pending.'
            ]);
        }

        $data = $request->validate([
            'jenis_kejadian' => 'required|string|max:100',
            'deskripsi_kejadian' => 'required|string',
            'lokasi_kejadian' => 'required|string|max:255',
            'bukti' => 'required|file|mimes:jpg,jpeg,png,mp4,mov,avi|max:10240',
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti')) {
            $buktiPath = $request->file('bukti')->store('bukti_laporan', 'public');
        }

        $laporan = Laporan::create([
            'warga_user_id' => $user->id,
            'jenis_kejadian' => $data['jenis_kejadian'],
            'deskripsi_kejadian' => $data['deskripsi_kejadian'],
            'lokasi_kejadian' => $data['lokasi_kejadian'],
            'bukti_path' => $buktiPath,
            'status' => 'pending',
        ]);

        return response()->json(['message' => 'Laporan berhasil dibuat', 'data' => $laporan], 201);
    }

    public function forward(Request $request, $id)
    {
        $user = $request->user();
        $role = $user->role;

        $laporan = Laporan::findOrFail($id);

        $payload = $request->validate([
            'content' => 'required|string',
        ]);

        if ($role === 'RT') {
            if ($laporan->laporan_rt !== null) {
                return response()->json(['message' => 'RT sudah pernah mengisi laporan ini'], 422);
            }
            $laporan->laporan_rt = $payload['content'];
            $laporan->rt_user_id = $user->id;
            $laporan->save();

        } elseif ($role === 'Petugas Keamanan') {
            if ($laporan->laporan_rt === null) {
                return response()->json(['message' => 'Belum ada laporan RT untuk diteruskan'], 422);
            }
            if ($laporan->laporan_petugas !== null) {
                return response()->json(['message' => 'Petugas sudah pernah mengisi laporan ini'], 422);
            }
            $laporan->laporan_petugas = $payload['content'];
            $laporan->petugas_user_id = $user->id;
            $laporan->save();

        } elseif ($role === 'Pihak Berwajib') {
            if ($laporan->laporan_petugas === null) {
                return response()->json(['message' => 'Belum ada laporan Petugas untuk direspon'], 422);
            }
            if ($laporan->laporan_pihak_berwajib !== null) {
                return response()->json(['message' => 'Pihak berwajib sudah pernah merespon'], 422);
            }
            $laporan->laporan_pihak_berwajib = $payload['content'];
            $laporan->pihak_berwajib_user_id = $user->id;
            $laporan->status = 'responded';
            $laporan->save();

        } else {
            return response()->json(['message' => 'Role tidak bisa forward/respond'], 403);
        }

        return response()->json(['message' => 'Berhasil diproses', 'data' => $laporan]);
    }

    public function destroy(Request $request, $id)
    {
        $user = $request->user();
        $role = $user->role;

        $laporan = Laporan::findOrFail($id);

        if ($role === 'Warga' && (int)$laporan->warga_user_id === (int)$user->id) {
            $laporan->delete();
            return response()->json(['message' => 'Laporan warga dihapus']);
        }

        if ($role === 'RT' && (int)$laporan->rt_user_id === (int)$user->id) {
            $laporan->laporan_rt = null;
            $laporan->rt_user_id = null;
            $laporan->save();
            return response()->json(['message' => 'Laporan RT dihapus dari estafet']);
        }

        if ($role === 'Petugas Keamanan' && (int)$laporan->petugas_user_id === (int)$user->id) {
            $laporan->laporan_petugas = null;
            $laporan->petugas_user_id = null;
            $laporan->save();
            return response()->json(['message' => 'Laporan petugas dihapus dari estafet']);
        }

        if ($role === 'Pihak Berwajib' && (int)$laporan->pihak_berwajib_user_id === (int)$user->id) {
            $laporan->laporan_pihak_berwajib = null;
            $laporan->pihak_berwajib_user_id = null;
            $laporan->status = 'pending';
            $laporan->save();
            return response()->json(['message' => 'Respon pihak berwajib dihapus']);
        }

        return response()->json(['message' => 'Tidak berhak menghapus laporan ini'], 403);
    }

    public function riwayatWarga(Request $request)
    {
        $user = $request->user();

        $data = \App\Models\Laporan::query()
            ->where('warga_user_id', $user->id)
            ->orderByDesc('created_at')
            ->get();

        return response()->json(['data' => $data], 200);
    }
}
