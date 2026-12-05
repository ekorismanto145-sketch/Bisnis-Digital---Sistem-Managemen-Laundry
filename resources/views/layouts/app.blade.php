<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'EcoSmart Laundry')</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        @media print {
            .no-print { display: none !important; }
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 min-h-screen flex flex-col">
    @auth
        <div class="flex flex-1 min-h-screen relative">
            <!-- Mobile Backdrop -->
            <div id="sidebar-backdrop" onclick="toggleSidebar()" class="fixed inset-0 bg-slate-950/60 z-40 hidden md:hidden no-print"></div>

            <!-- Sidebar (Responsive Drawer on Mobile, Static on Desktop) -->
            <aside id="sidebar" class="fixed inset-y-0 left-0 z-50 w-64 bg-slate-900 text-white flex flex-col justify-between shrink-0 transform -translate-x-full md:translate-x-0 md:static transition-transform duration-200 ease-in-out no-print">
                <div>
                    <div class="h-16 flex items-center justify-between px-5 border-b border-slate-800">
                        <div class="flex items-center gap-2.5">
                            <span class="bg-cyan-500 text-slate-950 p-1.5 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="4" y="2" width="16" height="20" rx="2" stroke-width="2"/>
                                    <circle cx="12" cy="13" r="4" stroke-width="2"/>
                                    <path d="M8 6h2M14 6h2" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="font-bold text-base tracking-wide">EcoSmart Laundry</span>
                        </div>
                        <button onclick="toggleSidebar()" class="md:hidden text-slate-400 hover:text-white text-xl leading-none cursor-pointer">&times;</button>
                    </div>

                    <div class="p-4 border-b border-slate-800">
                        <p class="text-sm font-semibold text-white truncate">{{ auth()->user()->name }}</p>
                        <span class="inline-block mt-1 px-2 py-0.5 text-[11px] rounded-full bg-cyan-600/30 text-cyan-300 uppercase font-semibold">
                            {{ auth()->user()->role }}
                        </span>
                    </div>

                    <nav class="p-3 space-y-1 text-sm">
                        <a href="{{ route('dashboard') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('dashboard') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
                            <span>Dashboard</span>
                        </a>

                        @if(auth()->user()->isKasir())
                            <a href="{{ route('transactions.pos') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('transactions.pos') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                <span>POS Outlet</span>
                            </a>
                            <a href="{{ route('transactions.create') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('transactions.create') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Transaksi Baru</span>
                            </a>
                        @elseif(!auth()->user()->isAdmin())
                            <a href="{{ route('transactions.create') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('transactions.create') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/></svg>
                                <span>Booking Laundry</span>
                            </a>
                        @endif

                        <a href="{{ route('transactions.history') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('transactions.history') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
                            <span>Riwayat Transaksi</span>
                        </a>

                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.services.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.services.*') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                                <span>Kelola Layanan</span>
                            </a>

                            <a href="{{ route('admin.vouchers.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.vouchers.*') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"/></svg>
                                <span>Kelola Voucher</span>
                            </a>

                            <a href="{{ route('admin.users.index') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.users.*') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                                <span>Kelola Staf & Pelanggan</span>
                            </a>

                            <a href="{{ route('admin.laporan') }}"
                               class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('admin.laporan') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/></svg>
                                <span>Laporan Keuangan</span>
                            </a>
                        @endif

                        <a href="{{ route('profile.edit') }}"
                           class="flex items-center gap-2.5 px-3 py-2.5 rounded-xl transition {{ request()->routeIs('profile.edit') ? 'bg-cyan-600 text-white font-semibold' : 'text-slate-300 hover:bg-slate-800 hover:text-white' }}">
                            <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                            <span>Profil Saya</span>
                        </a>

                        <form action="{{ route('logout') }}" method="POST" class="pt-2">
                            @csrf
                            <button type="submit" class="w-full flex items-center gap-2.5 px-3 py-2.5 rounded-xl bg-rose-600/90 hover:bg-rose-500 text-white text-sm font-semibold transition cursor-pointer">
                                <svg class="w-4 h-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"/>
                                </svg>
                                <span>Keluar</span>
                            </button>
                        </form>
                    </nav>
                </div>
            </aside>

            <!-- Main Content -->
            <div class="flex-1 flex flex-col min-w-0">
                <!-- Mobile Top Bar -->
                <header class="md:hidden bg-slate-900 text-white h-14 px-4 flex items-center justify-between shadow-sm no-print">
                    <button onclick="toggleSidebar()" class="p-2 rounded-lg hover:bg-slate-800 focus:outline-none cursor-pointer" aria-label="Buka Menu">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                        </svg>
                    </button>
                    <span class="font-bold text-sm tracking-wide text-cyan-400">EcoSmart Laundry</span>
                    <span class="text-xs px-2 py-0.5 rounded-full bg-cyan-600/30 text-cyan-300 uppercase">{{ auth()->user()->role }}</span>
                </header>

                <main class="flex-1 max-w-6xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
                    @if(session('success'))
                        <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm no-print">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if(session('error'))
                        <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm no-print">
                            {{ session('error') }}
                        </div>
                    @endif
                    @if($errors->any())
                        <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm no-print">
                            <ul class="list-disc list-inside space-y-1">
                                @foreach($errors->all() as $err)
                                    <li>{{ $err }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @yield('content')
                </main>

                <footer class="bg-slate-900 text-slate-400 text-xs py-4 text-center no-print">
                    &copy; {{ date('Y') }} EcoSmart Laundry &mdash; Sistem Informasi Manajemen Laundry
                </footer>
            </div>
        </div>
        <script>
            function toggleSidebar() {
                const sidebar = document.getElementById('sidebar');
                const backdrop = document.getElementById('sidebar-backdrop');
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            }
        </script>
    @else
        <!-- Navbar untuk Pengunjung (Belum Login) -->
        <nav class="bg-slate-900 text-white shadow-md no-print">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <div class="flex items-center gap-6">
                        <a href="{{ route('beranda') }}" class="flex items-center gap-2.5 font-bold text-lg tracking-wide text-cyan-400">
                            <span class="bg-cyan-500 text-slate-950 p-1.5 rounded-lg">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <rect x="4" y="2" width="16" height="20" rx="2" stroke-width="2"/>
                                    <circle cx="12" cy="13" r="4" stroke-width="2"/>
                                    <path d="M8 6h2M14 6h2" stroke-width="2" stroke-linecap="round"/>
                                </svg>
                            </span>
                            <span class="text-white hidden sm:inline">EcoSmart Laundry</span>
                        </a>
                        <div class="hidden md:flex items-center gap-4 text-sm">
                            <a href="{{ route('beranda') }}" class="hover:text-cyan-300 transition">Beranda</a>
                        </div>
                    </div>

                    <div class="flex items-center gap-3 text-sm">
                        <a href="{{ route('login') }}" class="hover:text-cyan-300 px-3 py-1.5 transition">Masuk</a>
                        <a href="{{ route('register') }}" class="bg-cyan-500 hover:bg-cyan-400 text-slate-950 font-semibold px-3 py-1.5 rounded-lg transition">
                            Daftar Member
                        </a>
                    </div>
                </div>
            </div>
        </nav>

        <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-6">
            @if(session('success'))
                <div class="mb-4 p-4 rounded-xl bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm no-print">
                    {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm no-print">
                    {{ session('error') }}
                </div>
            @endif
            @if($errors->any())
                <div class="mb-4 p-4 rounded-xl bg-rose-50 border border-rose-200 text-rose-800 text-sm no-print">
                    <ul class="list-disc list-inside space-y-1">
                        @foreach($errors->all() as $err)
                            <li>{{ $err }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="bg-slate-900 text-slate-400 text-xs py-4 text-center no-print">
            &copy; {{ date('Y') }} EcoSmart Laundry &mdash; Sistem Informasi Manajemen Laundry
        </footer>
    @endauth
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const storageKey = 'ecosmart_draft_' + window.location.pathname;
            const forms = document.querySelectorAll('form[method="POST"], form[method="post"]');
            if (!forms.length) return;

            const saved = JSON.parse(localStorage.getItem(storageKey) || '{}');
            forms.forEach((form, fIdx) => {
                const fields = form.querySelectorAll('input:not([type="hidden"]):not([type="password"]):not([type="file"]), select, textarea');
                fields.forEach(el => {
                    const key = fIdx + '_' + (el.name || el.id);
                    if (!el.name && !el.id) return;
                    if (saved[key] !== undefined) {
                        if (el.type === 'checkbox' || el.type === 'radio') {
                            el.checked = Boolean(saved[key]);
                        } else {
                            el.value = saved[key];
                        }
                        el.dispatchEvent(new Event('change', { bubbles: true }));
                        el.dispatchEvent(new Event('input', { bubbles: true }));
                    }

                    const saveHandler = () => {
                        const current = JSON.parse(localStorage.getItem(storageKey) || '{}');
                        current[key] = (el.type === 'checkbox' || el.type === 'radio') ? el.checked : el.value;
                        localStorage.setItem(storageKey, JSON.stringify(current));
                    };
                    el.addEventListener('input', saveHandler);
                    el.addEventListener('change', saveHandler);
                });

                form.addEventListener('submit', () => {
                    localStorage.removeItem(storageKey);
                });
            });
        });
    </script>
</body>
</html>
