<x-guest-layout>
    <form method="POST" action="{{ route('register') }}" id="registerForm">
        @csrf

        <!-- Name -->
        <div>
            <x-input-label for="name" :value="__('Name')" />
            <x-text-input id="name" class="block mt-1 w-full" type="text" name="name" :value="old('name')" required autofocus autocomplete="name" />
            <x-input-error :messages="$errors->get('name')" class="mt-2" />
        </div>

        <!-- Email Address -->
        <div class="mt-4">
            <x-input-label for="email" :value="__('Email')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autocomplete="username" />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <!-- Password -->
        <div class="mt-4">
            <x-input-label for="password" :value="__('Password')" />
            <x-text-input id="password" class="block mt-1 w-full"
                          type="password"
                          name="password"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password')" class="mt-2" />
        </div>

        <!-- Confirm Password -->
        <div class="mt-4">
            <x-input-label for="password_confirmation" :value="__('Confirm Password')" />
            <x-text-input id="password_confirmation" class="block mt-1 w-full"
                          type="password"
                          name="password_confirmation"
                          required autocomplete="new-password" />
            <x-input-error :messages="$errors->get('password_confirmation')" class="mt-2" />
        </div>

        <!-- Role -->
        <div class="mt-4">
            <x-input-label for="role" :value="__('Role')" />
            <select id="role" name="role"
                class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm"
                required>
                <option value="Warga" @selected(old('role')==='Warga')>Warga</option>
                <option value="RT" @selected(old('role')==='RT')>RT</option>
                <option value="Petugas Keamanan" @selected(old('role')==='Petugas Keamanan')>Petugas Keamanan</option>
                <option value="Pihak Berwajib" @selected(old('role')==='Pihak Berwajib')>Pihak Berwajib</option>
            </select>
            <x-input-error :messages="$errors->get('role')" class="mt-2" />
        </div>

        <!-- =========================
             ROLE FIELDS (DINAMIS)
        ========================== -->

        <!-- Warga fields -->
        <div id="fields-warga" class="mt-4 hidden">
            <div>
                <x-input-label for="alamat" :value="__('Alamat')" />
                <x-text-input id="alamat" class="block mt-1 w-full" type="text" name="alamat" :value="old('alamat')" />
                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="jenis_kelamin" :value="__('Jenis Kelamin')" />
                <select id="jenis_kelamin" name="jenis_kelamin"
                        class="block mt-1 w-full border-gray-300 focus:border-indigo-500 focus:ring-indigo-500 rounded-md shadow-sm">
                    <option value="">-- pilih --</option>
                    <option value="Laki-laki" @selected(old('jenis_kelamin')==='Laki-laki')>Laki-laki</option>
                    <option value="Perempuan" @selected(old('jenis_kelamin')==='Perempuan')>Perempuan</option>
                </select>
                <x-input-error :messages="$errors->get('jenis_kelamin')" class="mt-2" />
            </div>
        </div>

        <!-- RT fields -->
        <div id="fields-rt" class="mt-4 hidden">
            <div>
                <x-input-label for="umur_rt" :value="__('mur')" />
                <x-text-input id="umur_rt" class="block mt-1 w-full" type="number" name="umur" :value="old('umur')" min="1" />
                <x-input-error :messages="$errors->get('umur')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="alamat" :value="__('Alamat')" />
                <x-text-input id="alamat" class="block mt-1 w-full" type="text" name="alamat" :value="old('alamat')" />
                <x-input-error :messages="$errors->get('alamat')" class="mt-2" />
            </div>
        </div>

        <!-- Petugas Keamanan fields -->
        <div id="fields-petugas" class="mt-4 hidden">
            <div>
                <x-input-label for="instansi" :value="__('Instansi')" />
                <x-text-input id="instansi" class="block mt-1 w-full" type="text" name="instansi" :value="old('instansi')" />
                <x-input-error :messages="$errors->get('instansi')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="jabatan_petugas" :value="__('Jabatan')" />
                <x-text-input id="jabatan_petugas" class="block mt-1 w-full" type="text" name="jabatan" :value="old('jabatan')" />
                <x-input-error :messages="$errors->get('jabatan')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="shift_jaga" :value="__('Shift Jaga')" />
                <x-text-input id="shift_jaga" class="block mt-1 w-full" type="text" name="shift_jaga" :value="old('shift_jaga')" placeholder="Contoh: Pagi/Malam" />
                <x-input-error :messages="$errors->get('shift_jaga')" class="mt-2" />
            </div>

            <div class="mt-4">
                <x-input-label for="umur_petugas" :value="__('Umur')" />
                <x-text-input id="umur_petugas" class="block mt-1 w-full" type="number" name="umur" :value="old('umur')" min="1" />
                <x-input-error :messages="$errors->get('umur')" class="mt-2" />
            </div>
        </div>

        <!-- Pihak Berwajib fields -->
        <div id="fields-berwajib" class="mt-4 hidden">
            <div>
                <x-input-label for="instansi" :value="__('Instansi')" />
                <x-text-input id="instansi" class="block mt-1 w-full" type="text" name="instansi" :value="old('instansi')" />
                <x-input-error :messages="$errors->get('instansi')" class="mt-2" />
            </div>
        </div>

        <!-- Buttons -->
        <div class="flex items-center justify-end mt-6">
            <a class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500"
               href="{{ route('login') }}">
                {{ __('Already registered?') }}
            </a>

            <x-primary-button class="ms-4">
                {{ __('Register') }}
            </x-primary-button>
        </div>
    </form>

    <script>
        const roleEl = document.getElementById('role');

        const sections = {
            'Warga': document.getElementById('fields-warga'),
            'RT': document.getElementById('fields-rt'),
            'Petugas Keamanan': document.getElementById('fields-petugas'),
            'Pihak Berwajib': document.getElementById('fields-berwajib'),
        };

        // set required sesuai role
        const setRequired = (role) => {
            // reset all required
            document.querySelectorAll('#fields-warga input, #fields-warga select, #fields-rt input, #fields-rt select, #fields-petugas input, #fields-petugas select, #fields-berwajib input, #fields-berwajib select')
                .forEach(el => el.required = false);

            if (role === 'Warga') {
                document.querySelector('#fields-warga input[name="alamat"]').required = true;
                document.querySelector('#fields-warga select[name="jenis_kelamin"]').required = true;
            }
            if (role === 'RT') {
                document.querySelector('#fields-rt input[name="umur"]').required = true;
                document.querySelector('#fields-rt input[name="alamat"]').required = true;
            }
            if (role === 'Petugas Keamanan') {
                document.querySelector('#fields-petugas input[name="instansi"]').required = true;
                document.querySelector('#fields-petugas input[name="jabatan"]').required = true;
                document.querySelector('#fields-petugas input[name="shift_jaga"]').required = true;
                document.querySelector('#fields-petugas input[name="umur"]').required = true;
            }
            if (role === 'Pihak Berwajib') {
                document.querySelector('#fields-berwajib input[name="instansi"]').required = true;
            }
        };

        const render = () => {
            const role = roleEl.value;

            Object.values(sections).forEach(sec => sec.classList.add('hidden'));
            if (sections[role]) sections[role].classList.remove('hidden');

            setRequired(role);
        };

        roleEl.addEventListener('change', render);

        // initial render (untuk old('role'))
        render();
    </script>
</x-guest-layout>
