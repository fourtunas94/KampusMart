@extends('layouts.auth')
@section('title', $activeForm === 'register' ? 'Daftar' : 'Masuk')

@section('content')
<div id="auth-card" data-active-form="{{ $activeForm }}" class="grid w-full max-w-6xl grid-cols-1 overflow-hidden rounded-[2rem] border border-white/70 bg-white shadow-2xl lg:grid-cols-[0.9fr_1.1fr]">
    <section class="auth-visual relative isolate flex min-h-[230px] flex-col justify-between overflow-hidden p-6 text-white sm:min-h-[300px] sm:p-9 lg:min-h-[620px] lg:p-12">
        <div class="pointer-events-none absolute -right-20 -top-20 h-64 w-64 rounded-full border border-sky-400/30"></div>
        <div class="pointer-events-none absolute -bottom-28 -left-20 h-72 w-72 rounded-full border border-white/10"></div>

        <div class="relative z-10">
            <p class="mb-5 flex items-center gap-2 text-[10px] font-bold uppercase tracking-[0.28em] text-sky-200 sm:mb-8">
                <span class="h-px w-8 bg-sky-400"></span>
                KampusMart • Polmed
            </p>
            <h2 class="max-w-lg text-2xl font-semibold leading-tight tracking-tight sm:text-3xl lg:text-5xl">
                Temukan barang terbaik, <span class="font-serif italic text-sky-200">dengan cara yang lebih aman.</span>
            </h2>
            <p class="mt-4 max-w-md text-xs leading-relaxed text-slate-300 sm:mt-5 sm:text-sm">
                Marketplace kampus untuk preloved berkualitas, transaksi tepercaya, dan komunitas yang saling mendukung.
            </p>
        </div>

        <div class="relative z-10 mt-7 hidden grid-cols-2 gap-3 sm:grid lg:mt-12">
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                <span class="text-xs font-bold text-sky-300">01</span>
                <p class="mt-2 text-sm font-semibold">Transaksi terlindungi</p>
                <p class="mt-1 text-[11px] leading-relaxed text-slate-400">Pembayaran transfer ditahan admin sampai pesanan selesai.</p>
            </div>
            <div class="rounded-2xl border border-white/10 bg-white/5 p-4 backdrop-blur-sm">
                <span class="text-xs font-bold text-sky-300">02</span>
                <p class="mt-2 text-sm font-semibold">Dibuat untuk kampus</p>
                <p class="mt-1 text-[11px] leading-relaxed text-slate-400">Temukan kebutuhan kuliah dari komunitas sekitar.</p>
            </div>
        </div>

        <p class="relative z-10 mt-5 hidden text-[10px] tracking-wide text-slate-400 sm:block">BELANJA LEBIH TENANG • JUAL LEBIH MUDAH</p>
    </section>

    <section class="min-w-0 bg-white p-5 sm:p-8 lg:p-10">
        <div class="mb-7">
            <p class="text-[10px] font-bold uppercase tracking-[0.22em] text-baby-700">Akun KampusMart</p>
            <div role="tablist" aria-label="Pilih masuk atau daftar" class="mt-3 inline-flex rounded-full bg-stone-100 p-1">
                <a id="login-tab" href="{{ route('login') }}" role="tab" data-auth-tab="login" aria-controls="login-panel" aria-selected="{{ $activeForm === 'login' ? 'true' : 'false' }}"
                   class="rounded-full px-5 py-2 text-sm font-semibold transition {{ $activeForm === 'login' ? 'auth-tab-active' : 'text-slate-500 hover:text-slate-900' }}">
                    Masuk
                </a>
                <a id="register-tab" href="{{ route('register') }}" role="tab" data-auth-tab="register" aria-controls="register-panel" aria-selected="{{ $activeForm === 'register' ? 'true' : 'false' }}"
                   class="rounded-full px-5 py-2 text-sm font-semibold transition {{ $activeForm === 'register' ? 'auth-tab-active' : 'text-slate-500 hover:text-slate-900' }}">
                    Daftar
                </a>
            </div>
        </div>

        <section id="login-panel" role="tabpanel" aria-labelledby="login-tab" aria-hidden="{{ $activeForm === 'login' ? 'false' : 'true' }}" class="{{ $activeForm === 'login' ? '' : 'hidden' }}">
            @include('auth.partials.login-form')
        </section>

        <section id="register-panel" role="tabpanel" aria-labelledby="register-tab" aria-hidden="{{ $activeForm === 'register' ? 'false' : 'true' }}" class="{{ $activeForm === 'register' ? '' : 'hidden' }}">
            @include('auth.partials.register-form')
        </section>
    </section>
</div>

<script>
    (() => {
        const authCard = document.getElementById('auth-card');
        if (!authCard) return;

        const tabs = authCard.querySelectorAll('[data-auth-tab]');
        const panels = authCard.querySelectorAll('[role="tabpanel"]');
        const loginUrl = @json(route('login'));
        const registerUrl = @json(route('register'));
        const appName = @json(config('app.name', 'KampusMart'));

        const setActiveForm = (form, updateHistory = true) => {
            authCard.dataset.activeForm = form;

            tabs.forEach((tab) => {
                const isActive = tab.dataset.authTab === form;
                tab.setAttribute('aria-selected', String(isActive));
                tab.classList.toggle('auth-tab-active', isActive);
                tab.classList.toggle('text-slate-500', !isActive);
            });

            panels.forEach((panel) => {
                const isActive = panel.id === `${form}-panel`;
                panel.classList.toggle('hidden', !isActive);
                panel.setAttribute('aria-hidden', String(!isActive));
            });
            document.title = `${form === 'register' ? 'Daftar' : 'Masuk'} | ${appName}`;

            if (updateHistory) {
                const nextUrl = form === 'register' ? registerUrl : loginUrl;
                if (window.location.pathname !== new URL(nextUrl, window.location.origin).pathname) {
                    window.history.pushState({ authForm: form }, '', nextUrl);
                }
            }
        };

        tabs.forEach((tab) => {
            tab.addEventListener('click', (event) => {
                event.preventDefault();
                setActiveForm(tab.dataset.authTab);
            });
        });

        authCard.querySelectorAll('[data-auth-switch]').forEach((link) => {
            link.addEventListener('click', (event) => {
                event.preventDefault();
                setActiveForm(link.dataset.authSwitch);
            });
        });

        window.addEventListener('popstate', () => {
            const form = window.location.pathname === new URL(registerUrl, window.location.origin).pathname
                ? 'register'
                : 'login';
            setActiveForm(form, false);
        });
    })();
</script>
@endsection
