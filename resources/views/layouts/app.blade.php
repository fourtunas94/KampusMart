<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'KampusMart') - KampusMart</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    @include('layouts.partials.scroll-reveal')

    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .baby-gradient-btn {
            background: linear-gradient(135deg, #0EA5E9 0%, #0284C7 100%);
        }
        .baby-gradient-btn:hover {
            background: linear-gradient(135deg, #0284C7 0%, #0369A1 100%);
        }
        .hero-gradient {
            background: linear-gradient(125deg, #0369A1 0%, #0284C7 45%, #38BDF8 100%);
        }
        .hero-orb {
            position: absolute;
            border-radius: 9999px;
            background: radial-gradient(circle, rgba(255,255,255,0.22) 0%, rgba(255,255,255,0) 70%);
            pointer-events: none;
        }
    </style>
    @stack('head')
</head>
<body class="bg-[#F8FAFC] text-slate-800 min-h-screen flex flex-col">

    <!-- TOP NAVBAR PUTIH BERSIH -->
    <header class="bg-white/95 backdrop-blur-md border-b border-sky-100 sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-3 sm:px-4 lg:px-8 min-h-16 py-2 flex items-center justify-between gap-2 sm:gap-4">
            
            <!-- Brand Logo -->
            <a href="{{ route('home') }}" class="flex items-center gap-2.5 shrink-0">
                <div class="w-9 h-9 rounded-xl bg-baby-600 text-white flex items-center justify-center shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2.3" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                    </svg>
                </div>
                <span class="font-extrabold text-xl tracking-tight text-slate-900">Kampus<span class="text-baby-600">Mart</span></span>
            </a>

            <!-- Menu Tengah -->
            <nav class="hidden lg:flex items-center gap-4 xl:gap-7 text-sm font-semibold">
                <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'text-baby-600 bg-baby-50 px-3.5 py-1.5 rounded-full' : 'text-slate-600 hover:text-baby-600 transition' }}">
                    Beranda
                </a>
                <a href="{{ route('catalog.index') }}" class="{{ request()->routeIs('catalog.*') ? 'text-baby-600 bg-baby-50 px-3.5 py-1.5 rounded-full' : 'text-slate-600 hover:text-baby-600 transition' }}">
                    Katalog
                </a>
                @auth
                    <a href="{{ route('orders.buyer') }}" class="{{ request()->routeIs('orders.buyer') ? 'text-baby-600 bg-baby-50 px-3.5 py-1.5 rounded-full' : 'text-slate-600 hover:text-baby-600 transition' }}">
                        Pesanan Saya
                    </a>
                    <a href="{{ route('orders.seller') }}" class="{{ request()->routeIs('orders.seller') ? 'text-baby-600 bg-baby-50 px-3.5 py-1.5 rounded-full' : 'text-slate-600 hover:text-baby-600 transition' }}">
                        Pesanan Masuk
                    </a>
                    <a href="{{ route('seller.products.index') }}" class="{{ request()->routeIs('seller.products.*') ? 'text-baby-600 bg-baby-50 px-3.5 py-1.5 rounded-full' : 'text-slate-600 hover:text-baby-600 transition' }}">
                        Produk Saya
                    </a>
                @endauth
                <a href="{{ route('pages.faq') }}" class="{{ request()->routeIs('pages.faq') ? 'text-baby-600 bg-baby-50 px-3.5 py-1.5 rounded-full' : 'text-slate-600 hover:text-baby-600 transition' }}">
                    FAQ
                </a>
            </nav>

            <!-- Ikon Kanan (Search, Wishlist, Chat, Profil & Logout) -->
            <div class="flex items-center gap-1 sm:gap-2">
                <button id="mobile-menu-toggle" type="button" class="lg:hidden w-9 h-9 rounded-full hover:bg-baby-50 text-slate-600 hover:text-baby-600 flex items-center justify-center transition" aria-label="Buka menu" aria-controls="mobile-navigation" aria-expanded="false">
                    <svg id="mobile-menu-open-icon" class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4 6h16M4 12h16M4 18h16" />
                    </svg>
                    <svg id="mobile-menu-close-icon" class="hidden w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                    </svg>
                </button>

                <a href="{{ route('catalog.index') }}" title="Cari Produk" aria-label="Cari Produk" class="hidden sm:flex w-9 h-9 rounded-full hover:bg-baby-50 text-slate-600 hover:text-baby-600 items-center justify-center transition">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35m0 0A7.5 7.5 0 103.5 10.5a7.5 7.5 0 0013.15 6.15z" />
                    </svg>
                </a>

                @auth
                    <a href="{{ route('cart.index') }}" title="Keranjang Belanja" aria-label="Keranjang Belanja" class="w-9 h-9 rounded-full {{ request()->routeIs('cart.*') ? 'bg-baby-50 text-baby-600' : 'hover:bg-baby-50 text-slate-600 hover:text-baby-600' }} flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3 3h2l2.4 12.2a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 7H6" />
                            <circle cx="10" cy="20" r="1" />
                            <circle cx="18" cy="20" r="1" />
                        </svg>
                    </a>

                    @php
                        $unreadNotificationCount = auth()->user()->notifications()->where('is_read', false)->count();
                    @endphp
                    <a href="{{ route('notifications.index') }}" title="Notifikasi" aria-label="Notifikasi" class="relative w-9 h-9 rounded-full {{ request()->routeIs('notifications.*') ? 'bg-baby-50 text-baby-600' : 'hover:bg-baby-50 text-slate-600 hover:text-baby-600' }} flex items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15 17h5l-1.4-1.4A2 2 0 0118 14.2V11a6 6 0 00-4-5.7V5a2 2 0 10-4 0v.3A6 6 0 006 11v3.2a2 2 0 01-.6 1.4L4 17h5m6 0a3 3 0 11-6 0m6 0H9" />
                        </svg>
                        @if($unreadNotificationCount > 0)
                            <span class="absolute right-0 top-0 min-w-4 rounded-full bg-rose-500 px-1 text-center text-[9px] font-bold leading-4 text-white">
                                {{ $unreadNotificationCount > 99 ? '99+' : $unreadNotificationCount }}
                            </span>
                        @endif
                    </a>

                    <a href="{{ route('wishlist.index') }}" title="Favorit" aria-label="Favorit" class="hidden md:flex w-9 h-9 rounded-full hover:bg-baby-50 text-slate-600 hover:text-baby-600 items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z" />
                        </svg>
                    </a>

                    <a href="{{ route('chat.index') }}" title="Chat" aria-label="Chat" class="hidden md:flex w-9 h-9 rounded-full hover:bg-baby-50 text-slate-600 hover:text-baby-600 items-center justify-center transition">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M8 12h.01M12 12h.01M16 12h.01M21 12c0 4.418-4.03 8-9 8a9.863 9.863 0 01-4.255-.949L3 20l1.395-3.72C3.512 15.042 3 13.574 3 12c0-4.418 4.03-8 9-8s9 3.582 9 8z" />
                        </svg>
                    </a>

                    <a href="{{ route('profile.show') }}" aria-label="Profil" class="hidden sm:flex items-center gap-2 bg-baby-50 hover:bg-baby-100 border border-baby-200 pl-1.5 sm:pl-2 pr-1.5 sm:pr-3.5 py-1 rounded-full transition">
                        <div class="w-7 h-7 rounded-full bg-baby-600 text-white flex items-center justify-center text-xs font-bold">
                            {{ strtoupper(substr(auth()->user()->nama_lengkap, 0, 1)) }}
                        </div>
                        <span class="text-xs font-bold text-baby-800 hidden md:inline">{{ Str::words(auth()->user()->nama_lengkap, 1, '') }}</span>
                    </a>

                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="hidden sm:inline-flex bg-rose-50 hover:bg-rose-500 text-rose-600 hover:text-white border border-rose-200 text-xs font-bold px-3.5 py-1.5 rounded-full transition">
                            Logout
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="hidden sm:inline-flex text-xs font-bold text-slate-700 hover:text-baby-600 px-3 py-2">Masuk</a>
                    <a href="{{ route('register') }}" class="hidden sm:inline-flex baby-gradient-btn text-white text-xs font-bold px-4 py-2 rounded-full shadow-xs">Daftar</a>
                @endauth
            </div>
        </div>
        <nav id="mobile-navigation" class="hidden lg:hidden border-t border-sky-100 bg-white px-3 py-3 shadow-lg" aria-label="Navigasi utama">
            <div class="grid grid-cols-2 gap-2 text-sm font-semibold">
                <a href="{{ route('home') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('home') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Beranda</a>
                <a href="{{ route('catalog.index') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('catalog.*') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Katalog</a>
                @auth
                    <a href="{{ route('orders.buyer') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('orders.buyer') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Pesanan Saya</a>
                    <a href="{{ route('orders.seller') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('orders.seller') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Pesanan Masuk</a>
                    <a href="{{ route('seller.products.index') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('seller.products.*') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Produk Saya</a>
                    <a href="{{ route('cart.index') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('cart.*') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Keranjang</a>
                    <a href="{{ route('notifications.index') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('notifications.*') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Notifikasi</a>
                    <a href="{{ route('wishlist.index') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('wishlist.*') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Favorit</a>
                    <a href="{{ route('chat.index') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('chat.*') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Chat</a>
                    <a href="{{ route('profile.show') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('profile.show') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">Profil</a>
                    <a href="{{ route('pages.faq') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('pages.faq') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">FAQ</a>
                    <form method="POST" action="{{ route('logout') }}" class="col-span-2">
                        @csrf
                        <button type="submit" class="w-full rounded-xl bg-rose-50 px-3 py-2.5 text-left font-semibold text-rose-700">Logout</button>
                    </form>
                @else
                    <a href="{{ route('pages.faq') }}" class="rounded-xl px-3 py-2.5 {{ request()->routeIs('pages.faq') ? 'bg-baby-50 text-baby-700' : 'text-slate-600 hover:bg-slate-50' }}">FAQ</a>
                    <a href="{{ route('login') }}" class="rounded-xl px-3 py-2.5 font-bold text-slate-700 hover:bg-slate-50">Masuk</a>
                    <a href="{{ route('register') }}" class="rounded-xl bg-baby-600 px-3 py-2.5 font-bold text-white hover:bg-baby-700">Daftar</a>
                @endauth
            </div>
        </nav>
    </header>

    <!-- KONTEN UTAMA -->
    <main class="flex-1">
        @yield('content')
    </main>

    <!-- FOOTER MULTI-KOLOM -->
    <footer class="bg-white border-t border-sky-100 mt-12 sm:mt-16">
        <div class="max-w-7xl mx-auto px-4 lg:px-8 py-8 sm:py-12 grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-8 text-sm">
            <div>
                <div class="flex items-center gap-2 mb-3">
                    <div class="w-8 h-8 rounded-lg bg-baby-600 text-white flex items-center justify-center">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" />
                        </svg>
                    </div>
                    <span class="font-extrabold text-lg text-slate-900">Kampus<span class="text-baby-600">Mart</span></span>
                </div>
                <p class="text-slate-500 text-xs leading-relaxed">
                    Marketplace barang secondhand terpercaya untuk mahasiswa Politeknik Negeri Medan & masyarakat umum dengan perlindungan escrow.
                </p>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-3">Navigasi</h4>
                <ul class="space-y-2 text-xs text-slate-500">
                    <li><a href="{{ route('home') }}" class="hover:text-baby-600">Beranda</a></li>
                    <li><a href="{{ route('catalog.index') }}" class="hover:text-baby-600">Katalog Produk</a></li>
                    <li><a href="{{ route('pages.tentang') }}" class="hover:text-baby-600">Tentang Kami</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-3">Bantuan</h4>
                <ul class="space-y-2 text-xs text-slate-500">
                    <li><a href="{{ route('pages.faq') }}" class="hover:text-baby-600">Pusat Bantuan / FAQ</a></li>
                    <li><a href="{{ route('pages.syarat') }}" class="hover:text-baby-600">Syarat & Ketentuan</a></li>
                </ul>
            </div>

            <div>
                <h4 class="font-bold text-slate-900 mb-3">Metode Transaksi</h4>
                <div class="flex flex-wrap gap-2 text-xs font-semibold">
                    <span class="bg-baby-50 text-baby-700 border border-baby-200 px-3 py-1.5 rounded-lg">Escrow Transfer</span>
                    <span class="bg-baby-50 text-baby-700 border border-baby-200 px-3 py-1.5 rounded-lg">COD Kampus</span>
                </div>
            </div>
        </div>
    </footer>

    <script>
        (() => {
        const mobileMenuToggle = document.getElementById('mobile-menu-toggle');
        const mobileNavigation = document.getElementById('mobile-navigation');
        const mobileMenuOpenIcon = document.getElementById('mobile-menu-open-icon');
        const mobileMenuCloseIcon = document.getElementById('mobile-menu-close-icon');

        if (mobileMenuToggle && mobileNavigation) {
            const closeMobileMenu = () => {
                mobileNavigation.classList.add('hidden');
                mobileMenuToggle.setAttribute('aria-expanded', 'false');
                mobileMenuToggle.setAttribute('aria-label', 'Buka menu');
                mobileMenuOpenIcon.classList.remove('hidden');
                mobileMenuCloseIcon.classList.add('hidden');
            };

            mobileMenuToggle.addEventListener('click', () => {
                const isOpen = mobileMenuToggle.getAttribute('aria-expanded') === 'true';
                mobileNavigation.classList.toggle('hidden', isOpen);
                mobileMenuToggle.setAttribute('aria-expanded', String(!isOpen));
                mobileMenuToggle.setAttribute('aria-label', isOpen ? 'Buka menu' : 'Tutup menu');
                mobileMenuOpenIcon.classList.toggle('hidden', !isOpen);
                mobileMenuCloseIcon.classList.toggle('hidden', isOpen);
            });

            mobileNavigation.querySelectorAll('a').forEach((link) => {
                link.addEventListener('click', closeMobileMenu);
            });

            document.addEventListener('keydown', (event) => {
                if (event.key === 'Escape' && mobileMenuToggle.getAttribute('aria-expanded') === 'true') {
                    closeMobileMenu();
                    mobileMenuToggle.focus();
                }
            });

            window.addEventListener('resize', () => {
                if (window.innerWidth >= 1024) closeMobileMenu();
            });
        }
        })();
    </script>
</body>
</html>