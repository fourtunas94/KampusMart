<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KampusMart') | KampusMart</title>
    @vite('resources/css/app.css')
    @include('layouts.partials.scroll-reveal')
    <style>
        body { font-family: 'Inter', sans-serif; }
        .baby-gradient-btn { background: linear-gradient(135deg, #0ea5e9 0%, #0284c7 100%); }
        .baby-gradient-btn:hover { background: linear-gradient(135deg, #0284c7 0%, #0369a1 100%); }
        .auth-gradient { background: radial-gradient(circle at 8% 8%, rgba(56,189,248,.18), transparent 28%), linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 52%, #dbeafe 100%); }
        .auth-visual { background: radial-gradient(circle at 85% 15%, rgba(56,189,248,.25), transparent 28%), linear-gradient(145deg, #0b1f33 0%, #0c4a6e 58%, #0369a1 100%); }
        .auth-tab-active { color: #075985; background: #fff; box-shadow: 0 2px 8px rgba(15,23,42,.12); }
        .hero-orb { position: absolute; border-radius: 9999px; background: rgba(255,255,255,.35); filter: blur(2px); }
    </style>
</head>
<body class="min-h-screen auth-gradient flex flex-col text-slate-900">

<header class="w-full">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4 flex items-center justify-between gap-4">
        <a href="{{ route('home') }}" class="flex items-center gap-2">
            <div class="w-10 h-10 rounded-xl bg-slate-950 flex items-center justify-center text-sky-400 text-xl font-extrabold shadow">K</div>
            <div>
                <h1 class="text-lg font-extrabold text-slate-900 leading-tight">Kampus<span class="text-baby-600">Mart</span></h1>
                <p class="text-[9px] tracking-[2px] text-slate-500 font-semibold">CAMPUS MARKETPLACE</p>
            </div>
        </a>
        <a href="{{ route('home') }}" class="shrink-0 text-xs sm:text-sm font-semibold text-slate-600 hover:text-baby-700 transition">← <span class="hidden sm:inline">Kembali ke </span>Beranda</a>
    </div>
</header>

<main class="w-full flex-1 flex items-center justify-center px-3 py-4 sm:px-6 sm:py-8">
    @yield('content')
</main>

<footer class="text-center text-xs text-slate-500 px-4 pb-4">
    © {{ date('Y') }} KampusMart. All Rights Reserved.
</footer>

</body>
</html>