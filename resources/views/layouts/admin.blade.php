<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Admin Panel') - KampusMart</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">
    @include('layouts.partials.scroll-reveal')
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-[#F0F9FF] text-gray-800 min-h-screen flex">

    <!-- SIDEBAR KIRI (Gaya Biru Langit Cerah) -->
    <button id="admin-sidebar-backdrop" type="button" class="hidden fixed inset-0 z-40 bg-slate-950/50 md:hidden" aria-label="Tutup menu admin"></button>
    <aside id="admin-sidebar" class="fixed inset-y-0 left-0 z-50 w-64 -translate-x-full overflow-y-auto bg-gradient-to-b from-sky-400 via-sky-500 to-sky-700 text-white flex shrink-0 flex-col justify-between p-4 shadow-lg transition-transform duration-200 md:sticky md:top-0 md:z-auto md:h-screen md:translate-x-0">
        <div>
            <!-- Brand / Logo -->
            <div class="flex flex-col items-center py-6 border-b border-white/15 mb-6">
                <div class="w-12 h-12 bg-white rounded-full flex items-center justify-center mb-2 shadow">
                    <svg class="w-7 h-7 text-[#0284C7]" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <h1 class="font-bold text-xl tracking-wide">KampusMart</h1>
                <span class="text-[11px] uppercase tracking-widest text-sky-100 mt-0.5">Admin Panel</span>
            </div>

            <!-- Menu Navigasi (Highlight Putih / Biru Sangat Muda saat aktif) -->
            <nav class="space-y-1.5 text-sm">
                <a href="{{ route('admin.dashboard') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.dashboard') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z" />
                    </svg>
                    <span>Dashboard</span>
                </a>

                <a href="{{ route('admin.users.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.users.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z" />
                    </svg>
                    <span>Verifikasi Akun</span>
                </a>

                <a href="{{ route('admin.products.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.products.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z" />
                    </svg>
                    <span>Persetujuan Produk</span>
                </a>

                <a href="{{ route('admin.categories.index') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.categories.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16M8 6v.01M8 12v.01M8 18v.01" />
                    </svg>
                    <span>Kategori</span>
                </a>

                <a href="{{ route('admin.transactions.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.transactions.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <span>Transaksi Escrow</span>
                </a>

                <a href="{{ route('admin.payouts.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.payouts.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z" />
                    </svg>
                    <span>Payout Seller</span>
                </a>

                <a href="{{ route('admin.refunds.index') }}" 
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.refunds.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 15v-1a4 4 0 00-4-4H8m0 0l3 3m-3-3l3-3m9 14V5a2 2 0 00-2-2H6a2 2 0 00-2 2v16l4-2 4 2 4-2 4 2z" />
                    </svg>
                    <span>Refund Buyer</span>
                </a>

                <a href="{{ route('admin.payment-settings.edit') }}"
                   class="flex items-center gap-3 px-4 py-3 rounded-lg transition {{ request()->routeIs('admin.payment-settings.*') ? 'bg-white text-[#0369A1] font-semibold shadow-sm' : 'text-sky-50 hover:bg-white/15 hover:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z" />
                    </svg>
                    <span>Pembayaran (Bank, DANA, QRIS)</span>
                </a>
            </nav>
        </div>

        <!-- Tombol Logout Bawah -->
        <div class="pt-4 border-t border-white/15">
            <form method="POST" action="{{ route('admin.logout') }}">
                @csrf
                <button type="submit" class="w-full flex items-center justify-center gap-2 bg-rose-500 hover:bg-rose-600 text-white text-sm font-medium py-2.5 px-4 rounded-lg transition shadow">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1" />
                    </svg>
                    <span>Logout</span>
                </button>
            </form>
        </div>
    </aside>

    <!-- KONTEN UTAMA -->
    <div class="min-w-0 flex-1 flex flex-col overflow-x-hidden">
        <!-- TOP BAR -->
        <header class="px-4 sm:px-6 lg:px-8 py-3 sm:py-4 flex flex-wrap justify-between items-center gap-3 sm:gap-4">
            <div class="flex min-w-0 items-center gap-2 sm:gap-3">
                <button id="admin-sidebar-toggle" type="button" class="md:hidden inline-flex h-10 w-10 shrink-0 items-center justify-center rounded-xl border border-sky-100 bg-white text-sky-700 shadow-sm" aria-label="Buka menu admin" aria-controls="admin-sidebar" aria-expanded="false">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                </button>
                <div class="hidden sm:flex bg-white px-3.5 py-1.5 rounded-lg border border-sky-100 text-xs font-medium text-gray-700 items-center gap-2 shadow-xs">
                    <span class="w-2 h-2 rounded-full bg-[#0284C7]"></span>
                    <span>Politeknik Negeri Medan</span>
                </div>
                <div class="hidden sm:block bg-white px-3.5 py-1.5 rounded-lg border border-sky-100 text-xs text-gray-500 shadow-xs">
                    {{ now()->translatedFormat('d M Y') }}
                </div>
            </div>

            <div class="flex items-center gap-2 sm:gap-3">
                @php
                    $adminUnreadNotificationCount = auth('admin')->user()->notifications()->where('is_read', false)->count();
                @endphp
                <a href="{{ route('admin.notifications.index') }}" class="relative inline-flex h-10 w-10 items-center justify-center rounded-xl border border-sky-100 bg-white text-gray-600 shadow-xs transition hover:bg-sky-50 hover:text-sky-700" aria-label="Notifikasi Admin" title="Notifikasi">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4.5-5.8V4a1.5 1.5 0 00-3 0v1.2A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                    </svg>
                    @if($adminUnreadNotificationCount > 0)
                        <span class="absolute -right-1.5 -top-1.5 min-w-5 rounded-full bg-rose-500 px-1.5 py-0.5 text-center text-[10px] font-bold leading-4 text-white">
                            {{ $adminUnreadNotificationCount > 99 ? '99+' : $adminUnreadNotificationCount }}
                        </span>
                    @endif
                </a>
                <div class="bg-white px-2 sm:px-3.5 py-1.5 rounded-lg border border-sky-100 flex items-center gap-2.5 shadow-xs">
                    <div class="w-7 h-7 rounded-full bg-[#0284C7] text-white flex items-center justify-center text-xs font-bold">
                        {{ strtoupper(substr(auth('admin')->user()->nama ?? 'A', 0, 1)) }}
                    </div>
                    <span class="hidden sm:inline text-sm font-medium text-gray-700">{{ auth('admin')->user()->nama }}</span>
                </div>
            </div>
        </header>

        <!-- AREA KONTEN HALAMAN -->
        <main class="min-w-0 px-4 sm:px-6 lg:px-8 pb-8 sm:pb-10 flex-1">
            @yield('content')
        </main>
    </div>

    <script>
        (() => {
        const adminSidebar = document.getElementById('admin-sidebar');
        const adminSidebarToggle = document.getElementById('admin-sidebar-toggle');
        const adminSidebarBackdrop = document.getElementById('admin-sidebar-backdrop');

        if (adminSidebar && adminSidebarToggle && adminSidebarBackdrop) {
            const closeAdminSidebar = () => {
                adminSidebar.classList.add('-translate-x-full');
                adminSidebar.classList.remove('translate-x-0');
                adminSidebarBackdrop.classList.add('hidden');
                adminSidebarToggle.setAttribute('aria-expanded', 'false');
                adminSidebarToggle.setAttribute('aria-label', 'Buka menu admin');
            };

            adminSidebarToggle.addEventListener('click', () => {
                const isOpen = adminSidebarToggle.getAttribute('aria-expanded') === 'true';
                adminSidebar.classList.toggle('-translate-x-full', isOpen);
                adminSidebar.classList.toggle('translate-x-0', !isOpen);
                adminSidebarBackdrop.classList.toggle('hidden', isOpen);
                adminSidebarToggle.setAttribute('aria-expanded', String(!isOpen));
                adminSidebarToggle.setAttribute('aria-label', isOpen ? 'Buka menu admin' : 'Tutup menu admin');
            });

            adminSidebarBackdrop.addEventListener('click', closeAdminSidebar);
            adminSidebar.querySelectorAll('nav a').forEach((link) => {
                link.addEventListener('click', closeAdminSidebar);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && adminSidebarToggle.getAttribute('aria-expanded') === 'true') {
                    closeAdminSidebar();
                    adminSidebarToggle.focus();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 768) closeAdminSidebar();
            });
        }
        })();
    </script>
</body>
</html>