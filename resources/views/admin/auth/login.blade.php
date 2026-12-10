<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Admin | KampusMart</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('layouts.partials.scroll-reveal')
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: linear-gradient(135deg, #E0F2FE 0%, #BAE6FD 50%, #7DD3FC 100%);
        }
        .sky-btn {
            background: linear-gradient(90deg, #38BDF8 0%, #0EA5E9 100%);
        }
        .sky-btn:hover {
            background: linear-gradient(90deg, #0EA5E9 0%, #0284C7 100%);
        }
    </style>
</head>
<body class="min-h-screen flex items-center justify-center p-6">

    <!-- KARTU LOGIN ADMIN -->
    <div data-scroll-reveal class="admin-login-card bg-white w-full max-w-md rounded-3xl shadow-xl p-8 md:p-10 border border-white/70">
        
        <!-- Header Logo & Judul -->
        <div class="text-center mb-7">
            <div class="w-16 h-16 mx-auto rounded-full bg-[#0284C7] text-white flex items-center justify-center shadow-md mb-4">
                <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                </svg>
            </div>

            <h1 class="text-2xl md:text-[26px] font-extrabold text-slate-900 tracking-tight">
                KampusMart
            </h1>

            <div class="mt-2 inline-block bg-[#E0F2FE] text-[#0284C7] text-xs font-bold px-4 py-1.5 rounded-full">
                Admin Panel • Politeknik Negeri Medan
            </div>

            <p class="text-base font-bold text-slate-600 mt-5">
                Masuk ke Akun Administrator
            </p>
        </div>

        <!-- Alert Sukses / Error -->
        @if(session('success'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 px-4 py-3 rounded-xl mb-5 text-xs font-semibold">
                {{ session('success') }}
            </div>
        @endif

        @if(session('error'))
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-xl mb-5 text-xs font-semibold">
                {{ session('error') }}
            </div>
        @endif

        <!-- Form Login Admin -->
        <form method="POST" action="{{ route('admin.login') }}" class="space-y-4">
            @csrf

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    EMAIL ADMIN
                </label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@kampusmart.com"
                       class="w-full bg-[#E8F0FE] border border-sky-100 rounded-xl px-4 py-3 text-sm text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:bg-white transition">
                @error('email')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label class="block text-xs font-bold uppercase tracking-wider text-slate-700 mb-1.5">
                    PASSWORD
                </label>
                <input type="password" name="password" required placeholder="••••••••"
                       class="w-full bg-[#E8F0FE] border border-sky-100 rounded-xl px-4 py-3 text-sm text-slate-800 font-medium focus:outline-none focus:ring-2 focus:ring-[#38BDF8] focus:bg-white transition">
                @error('password')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <div class="pt-3">
                <button type="submit"
                        class="w-full sky-btn text-white font-bold py-3.5 rounded-xl shadow-md transition text-sm">
                    Login Admin
                </button>
            </div>
        </form>

        <!-- Link Kembali ke Halaman Utama -->
        <div class="mt-6 pt-5 border-t border-slate-100 text-center">
            <a href="{{ route('home') }}" class="text-xs font-semibold text-slate-400 hover:text-[#0284C7] transition">
                ← Kembali ke Halaman Utama
            </a>
        </div>

    </div>

</body>
</html>