<?php
namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\PetugasKeamanan;
use App\Models\PihakBerwajib;
use App\Models\RT;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Auth\Events\Registered;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules;
use Illuminate\View\View;

class RegisteredUserController extends Controller
{
    /**
     * Display the registration view.
     */
    public function create(): View
    {
        return view('auth.register');
    }

    /**
     * Handle an incoming registration request.
     *
     * @throws \Illuminate\Validation\ValidationException
     */
    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'name'          => ['required', 'string', 'max:255'],
            'email'         => ['required', 'string', 'lowercase', 'email', 'max:255', 'unique:' . User::class],
            'password'      => ['required', 'confirmed', Rules\Password::defaults()],
            'role'          => ['required', 'in:Warga,RT,Pihak Berwajib,Petugas Keamanan'],

            // field tambahan per role (boleh kosong tergantung form)
            'alamat'        => ['nullable', 'string'],
            'jenis_kelamin' => ['nullable', 'in:Laki-laki,Perempuan'],
            'umur'          => ['nullable', 'integer', 'min:1'],
            'instansi'      => ['nullable', 'string'],
            'jabatan'       => ['nullable', 'string'],
            'shift_jaga'    => ['nullable', 'string'],
        ]);

        $user = DB::transaction(function () use ($validated) {
            $user = User::create([
                'name'     => $validated['name'],
                'email'    => $validated['email'],
                'password' => Hash::make($validated['password']),
                'role'     => $validated['role'],
            ]);

            switch ($validated['role']) {
                case 'Warga':
                    Warga::create([
                        'user_id'         => $user->id,
                        'alamat'    => $validated['alamat'] ?? '-',
                        'jenis_kelamin'   => $validated['jenis_kelamin'] ?? 'Laki-laki',
                        'id_panic_button' => '-',
                    ]);
                    break;

                case 'RT':
                    RT::create([
                        'user_id'    => $user->id,
                        'umur'       => (int) ($validated['umur'] ?? 0),
                        'alamat'  => $validated['alamat'] ?? '-',
                    ]);
                    break;

                case 'Petugas Keamanan':
                    PetugasKeamanan::create([
                        'user_id'    => $user->id,
                        'instansi'   => $validated['instansi'] ?? '-',
                        'jabatan'    => $validated['jabatan'] ?? '-',
                        'shift_jaga' => $validated['shift_jaga'] ?? '-',
                        'umur'       => (int) ($validated['umur'] ?? 0),
                    ]);
                    break;

                case 'Pihak Berwajib':
                    PihakBerwajib::create([
                        'user_id'  => $user->id,
                        'instansi' => $validated['instansi'] ?? '-',
                    ]);
                    break;
            }

            return $user;
        });

        event(new Registered($user));
        Auth::login($user);

        // arahkan sesuai role, biar habis register langsung masuk dashboard role
        return match ($user->role) {
            'Warga'            => redirect()->route('dashboard.warga'),
            'RT'               => redirect()->route('dashboard.rt'),
            'Petugas Keamanan' => redirect()->route('dashboard.petugas'),
            'Pihak Berwajib'   => redirect()->route('dashboard.berwajib'),
            default            => redirect()->route('dashboard'),
        };
    }

}
