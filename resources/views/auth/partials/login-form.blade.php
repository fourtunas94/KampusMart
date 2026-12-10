<div>
    <h1 class="text-xl font-extrabold tracking-tight text-slate-900 sm:text-2xl">Selamat datang kembali</h1>
    <p class="mt-1 text-sm text-slate-500">Masuk untuk melanjutkan transaksi di KampusMart.</p>

    @if(session('success'))
        <div role="status" class="mt-5 rounded-xl border border-green-200 bg-green-50 p-3 text-sm text-green-800">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">{{ session('error') }}</div>
    @endif
    @if($errors->any())
        <div role="alert" class="mt-5 rounded-xl border border-red-200 bg-red-50 p-3 text-sm text-red-800">
            @foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="mt-6 space-y-4">
        @csrf
        <div>
            <label for="login-email" class="mb-1.5 block text-sm font-semibold text-slate-700">Email</label>
            <input id="login-email" type="email" name="email" value="{{ old('email') }}" required autocomplete="email"
                   placeholder="nama@email.com"
                   class="w-full rounded-xl border border-baby-200 bg-white px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
        </div>

        <div>
            <label for="login-password" class="mb-1.5 block text-sm font-semibold text-slate-700">Password</label>
            <input id="login-password" type="password" name="password" required autocomplete="current-password"
                   placeholder="Masukkan password"
                   class="w-full rounded-xl border border-baby-200 bg-white px-4 py-3 text-sm focus:border-baby-500 focus:outline-none focus:ring-2 focus:ring-baby-200">
        </div>

        <div class="flex items-center gap-2">
            <input type="checkbox" name="remember" id="remember" class="rounded border-baby-300 text-baby-600 focus:ring-baby-400">
            <label for="remember" class="select-none text-sm text-slate-600">Ingat saya</label>
        </div>

        <button type="submit" class="baby-gradient-btn w-full rounded-xl py-3.5 font-bold text-white shadow-md transition">
            Masuk ke Akun <span aria-hidden="true">→</span>
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        Belum punya akun?
        <a href="{{ route('register') }}" data-auth-switch="register" class="font-bold text-baby-700 hover:underline">Daftar sekarang</a>
    </p>
</div>
