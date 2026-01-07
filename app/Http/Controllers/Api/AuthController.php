<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

use App\Models\User;
use App\Models\Warga;
use App\Models\RT;
use App\Models\PihakBerwajib;
use App\Models\PetugasKeamanan;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $validated = $request->validate([
            'email'    => 'required|email',
            'password' => 'required',
        ]);

        if (!Auth::attempt($validated)) {
            return response()->json(['message' => 'Email atau password salah'], 401);
        }

        $user = User::where('email', $validated['email'])->firstOrFail();

        $user->tokens()->delete();
        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'token' => $token,
            'user'  => [
                'id'    => $user->id,
                'name'  => $user->name,
                'email' => $user->email,
                'role'  => $user->role,
            ],
        ]);
    }

    // REGISTER WARGA
    public function registerWarga(Request $request)
    {
        $allowedGender = ['Laki-laki', 'Perempuan'];
        
        // DEBUG
        // \Log::info('REGISTER WARGA PAYLOAD', $request->all());

        $validated = $request->validate([
            'name'          => 'required|string',
            'email'         => 'required|email|unique:users,email',
            'password'      => 'required|string|min:6',
            'alamat'  => 'required|string',
            'jenis_kelamin' => ['required', Rule::in($allowedGender)],
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'Warga',
            ]);

            Warga::create([
                'user_id'         => $user->id,
                'alamat'          => $validated['alamat'],
                'id_panic_button' => '-', 
                'jenis_kelamin'   => $validated['jenis_kelamin'],
            ]);
        });

        return response()->json(['message' => 'Registrasi warga berhasil'], 201);
    }

    // REGISTER RT
    public function registerRT(Request $request)
    {
        $validated = $request->validate([
            'name'        => 'required|string',
            'email'       => 'required|email|unique:users,email',
            'password'    => 'required|string|min:6',
            'umur'        => 'required|integer|min:1',
            'alamat_rt'   => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'RT',
            ]);

            RT::create([
                'user_id'    => $user->id,
                'umur'       => (int) $validated['umur'],
                'alamat'  => $validated['alamat'],
            ]);
        });

        return response()->json(['message' => 'Registrasi RT berhasil'], 201);
    }

    // REGISTER PIHAK BERWAJIB
    public function registerPihakBerwajib(Request $request)
    {
        $validated = $request->validate([
            'name'     => 'required|string',
            'email'    => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'instansi' => 'required|string',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'Pihak Berwajib',
            ]);

            PihakBerwajib::create([
                'user_id'  => $user->id,
                'instansi' => $validated['instansi'],
            ]);
        });

        return response()->json(['message' => 'Registrasi pihak berwajib berhasil'], 201);
    }

    // REGISTER PETUGAS KEAMANAN
    public function registerPetugasKeamanan(Request $request)
    {
        $validated = $request->validate([
            'name'       => 'required|string',
            'email'      => 'required|email|unique:users,email',
            'password'   => 'required|string|min:6',
            'instansi'   => 'required|string',
            'jabatan'    => 'required|string',
            'shift_jaga' => 'required|string',
            'umur'       => 'required|integer|min:1',
        ]);

        DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => 'Petugas Keamanan',
            ]);

            PetugasKeamanan::create([
                'user_id'    => $user->id,
                'jabatan'    => $validated['jabatan'],
                'shift_jaga' => $validated['shift_jaga'],
                'instansi'   => $validated['instansi_petugas'],
                'umur'       => (int) $validated['umur'],
            ]);
        });

        return response()->json(['message' => 'Registrasi petugas keamanan berhasil'], 201);
    }
}
