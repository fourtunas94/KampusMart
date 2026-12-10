<div>
    <h1 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Buat akun baru</h1>
    <p class="mt-1 text-sm text-slate-500">Bergabung dan mulai bertransaksi dengan aman.</p>

    @if($errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
            <ul class="list-disc space-y-0.5 pl-4">
                @foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" enctype="multipart/form-data" class="mt-6 space-y-4">
        @csrf

        <fieldset>
            <legend class="mb-1.5 block text-sm font-semibold text-slate-700">Jenis pengguna</legend>
            <div class="grid grid-cols-2 gap-3">
                <label class="cursor-pointer">
                    <input type="radio" name="jenis_pengguna" value="polmed" class="peer sr-only"
                           {{ old('jenis_pengguna') === 'polmed' ? 'checked' : '' }}>
                    <span class="block rounded-xl border-2 border-baby-200 p-3 text-center transition peer-checked:border-baby-500 peer-checked:bg-baby-50 sm:p-4">
                        <span class="mb-1 block text-xl" aria-hidden="true">🎓</span>
                        <span class="block text-xs font-bold sm:text-sm">Mahasiswa Polmed</span>
                        <span class="mt-0.5 block text-[11px] text-slate-500">Seller gratis</span>
                    </span>
                </label>
                <label class="cursor-pointer">
                    <input type="radio" name="jenis_pengguna" value="umum" class="peer sr-only"
                           {{ old('jenis_pengguna', 'umum') === 'umum' ? 'checked' : '' }}>
                    <span class="block rounded-xl border-2 border-baby-200 p-3 text-center transition peer-checked:border-baby-500 peer-checked:bg-baby-50 sm:p-4">
                        <span class="mb-1 block text-xl" aria-hidden="true">👤</span>
                        <span class="block text-xs font-bold sm:text-sm">Pengguna Umum</span>
                        <span class="mt-0.5 block text-[11px] text-slate-500">Termasuk USU</span>
                    </span>
                </label>
            </div>
        </fieldset>

        <div>
            <label for="register-name" class="mb-1.5 block text-sm font-semibold text-slate-700">Nama lengkap</label>
            <input id="register-name" type="text" name="nama_lengkap" value="{{ old('nama_lengkap') }}" required autocomplete="name"
                   class="w-full rounded-xl border border-baby-200 px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label for="register-email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
                <input id="register-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                       class="w-full rounded-xl border border-baby-200 px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
            </div>
            <div>
                <label for="register-phone" class="mb-1.5 block text-sm font-semibold text-slate-700">Nomor HP</label>
                <input id="register-phone" type="text" name="nomor_hp" value="{{ old('nomor_hp') }}" required autocomplete="tel"
                       class="w-full rounded-xl border border-baby-200 px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
            </div>
        </div>

        <div id="data-polmed" class="hidden space-y-3 rounded-2xl border border-baby-200 bg-baby-50 p-4 sm:p-5">
            <h2 class="flex items-center gap-2 font-bold text-baby-800">🎓 Data mahasiswa Polmed</h2>
            <div>
                <label for="nim" class="mb-1.5 block text-sm font-semibold text-slate-700">NIM</label>
                <input type="text" name="nim" id="nim" value="{{ old('nim') }}"
                       class="w-full rounded-xl border border-baby-200 bg-white px-4 py-3 text-sm">
            </div>
            <div>
                <label for="program_studi" class="mb-1.5 block text-sm font-semibold text-slate-700">Program studi</label>
                <input type="text" name="program_studi" id="program_studi" value="{{ old('program_studi') }}"
                       class="w-full rounded-xl border border-baby-200 bg-white px-4 py-3 text-sm">
            </div>
            <div>
                <label for="foto_ktm" class="mb-1.5 block text-sm font-semibold text-slate-700">Foto KTM</label>
                <input type="file" name="foto_ktm" id="foto_ktm" accept="image/*"
                       class="w-full rounded-xl border border-baby-200 bg-white px-3 py-2.5 text-sm">
                <p class="mt-1 text-xs text-slate-500">JPG/PNG, maksimal 2 MB.</p>
            </div>
            <p class="text-xs text-baby-700">Data akan diverifikasi admin sebelum akun aktif.</p>
        </div>

        <div class="grid grid-cols-1 gap-3 sm:grid-cols-2">
            <div>
                <label for="register-password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
                <input id="register-password" type="password" name="password" required autocomplete="new-password"
                       class="w-full rounded-xl border border-baby-200 px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
            </div>
            <div>
                <label for="register-password-confirmation" class="mb-1.5 block text-sm font-semibold text-slate-700">Konfirmasi password</label>
                <input id="register-password-confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                       class="w-full rounded-xl border border-baby-200 px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
            </div>
        </div>

        <button type="submit" class="baby-gradient-btn w-full rounded-xl py-3.5 font-bold text-white shadow-md transition">
            Buat Akun <span aria-hidden="true">→</span>
        </button>
    </form>

    <p class="mt-5 text-center text-xs text-slate-500">
        Dengan mendaftar, kamu menyetujui
        <a href="{{ route('pages.syarat') }}" class="font-semibold text-baby-700 underline">Syarat & Ketentuan</a>.
    </p>
    <p class="mt-3 text-center text-sm text-slate-600">
        Sudah punya akun?
        <a href="{{ route('login') }}" data-auth-switch="login" class="font-bold text-baby-700 hover:underline">Masuk</a>
    </p>
</div>

<script>
    (() => {
        const radios = document.querySelectorAll('input[name="jenis_pengguna"]');
        const dataPolmed = document.getElementById('data-polmed');
        const nim = document.getElementById('nim');
        const programStudi = document.getElementById('program_studi');
        const fotoKtm = document.getElementById('foto_ktm');

        if (!dataPolmed || !nim || !programStudi || !fotoKtm) return;

        const updatePolmedFields = () => {
            const selectedType = document.querySelector('input[name="jenis_pengguna"]:checked');
            const isPolmed = selectedType?.value === 'polmed';
            dataPolmed.classList.toggle('hidden', !isPolmed);
            nim.required = isPolmed;
            programStudi.required = isPolmed;
            fotoKtm.required = isPolmed;
            nim.disabled = !isPolmed;
            programStudi.disabled = !isPolmed;
            fotoKtm.disabled = !isPolmed;
        };

        radios.forEach((radio) => radio.addEventListener('change', updatePolmedFields));
        updatePolmedFields();
    })();
</script>
