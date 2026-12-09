<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Jokikan - Solusi Joki Tugas Kuliah Profesional</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script
        src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"
        defer
    ></script>
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet" />
    <link rel="preconnect" href="https://fonts.googleapis.com" />
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin />
    <link
        href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet"
    />

    <style>
        html {
            scroll-behavior: smooth;
        }
        body {
            font-family: "Plus Jakarta Sans", sans-serif;
        }
    </style>
</head>
<body class="bg-slate-50 text-slate-800 overflow-x-hidden">
    <nav
        x-data="{ openMobile: false, openProfile: false }"
        class="bg-white/80 backdrop-blur-md sticky top-0 z-50 border-b border-slate-100"
    >
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a
                        href="/"
                        class="text-2xl font-extrabold text-blue-600 tracking-tight"
                        >Joki<span class="text-amber-500">kan.</span></a
                    >
                </div>
                <div
                    class="hidden md:flex items-center space-x-8 font-medium text-sm"
                >
                    <a
                        href="/#fitur"
                        class="text-slate-600 hover:text-blue-600 transition"
                        >Fitur</a
                    >
                    <a
                        href="/#layanan"
                        class="text-slate-600 hover:text-blue-600 transition"
                        >Layanan</a
                    >

                    @auth
                        <div class="relative">
                            <button
                                @click="openProfile = !openProfile"
                                @click.away="openProfile = false"
                                class="flex items-center space-x-3 focus:outline-none bg-slate-50 hover:bg-slate-100 px-3 py-1.5 rounded-2xl border border-slate-100 transition"
                            >
                                <div
                                    class="w-8 h-8 rounded-xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-bold text-sm shadow-md shadow-blue-100"
                                >
                                    {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
                                </div>
                                <span
                                    class="text-slate-700 font-semibold text-sm"
                                    >{{ Auth::user()->name }}</span
                                >
                                <svg class="w-4 h-4 text-slate-400 transition-transform" :class="{ 'rotate-180': openProfile }" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                            </button>
                            <div
                                x-show="openProfile"
                                x-transition:enter="transition ease-out duration-200"
                                x-transition:enter-start="opacity-0 scale-95"
                                x-transition:enter-end="opacity-100 scale-100"
                                ...
                                class="absolute right-0 mt-2 w-56 bg-white rounded-2xl shadow-xl border border-slate-100 py-2 z-50 origin-top-right"
                            >
                                @if (Auth::user()->role_id == 1)
                                    <a
                                        href="{{ route('admin.dashboard') }}"
                                        class="flex items-center px-4 py-2.5 text-sm text-red-600 bg-red-50/50 hover:bg-red-50 font-bold transition"
                                    >
                                        <span class="mr-2">⚙️</span> Panel Utama
                                        Admin
                                    </a>
                                    <div
                                        class="border-t border-slate-100 my-1"
                                    ></div>
                                @endif

                                @if (Auth::user()->role_id != 3)
                                    <div
                                        class="px-4 py-2 border-b border-slate-50"
                                    >
                                        <p class="text-xs text-slate-400 font-medium">Masuk sebagai</p>
                                        <p class="text-xs font-bold text-blue-600 uppercase mt-0.5">
                                            {{ Auth::user()->role_id == 1 ? 'Admin' : 'Joki Team' }}
                                        </p>
                                    </div>
                                @endif

                                <a
                                    href="/profile"
                                    class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition"
                                >
                                    <span class="mr-2">👤</span> Profil Saya
                                </a>
                                <a
                                    href="{{ route('orders.index') }}"
                                    class="flex items-center px-4 py-2.5 text-sm text-slate-700 hover:bg-slate-50 transition"
                                >
                                    <span class="mr-2">📜</span> Histori Joki
                                    Kamu
                                </a>

                                <div
                                    class="border-t border-slate-100 my-1"
                                ></div>

                                <form
                                    action="{{ route('logout') }}"
                                    method="POST"
                                >
                                    @csrf
                                    <button
                                        type="submit"
                                        class="w-full flex items-center text-left px-4 py-2.5 text-sm text-red-600 hover:bg-red-50 font-medium transition"
                                    >
                                        <span class="mr-2">🚪</span> Keluar
                                        Sistem
                                    </button>
                                </form>
                            </div>
                        </div>
                    @else
                        <a
                            href="/login"
                            class="text-slate-600 hover:text-blue-600 transition"
                            >Masuk</a
                        >
                        <a
                            href="/register"
                            class="bg-blue-600 text-white px-5 py-2.5 rounded-xl hover:bg-blue-700 shadow-md shadow-blue-200 transition"
                            >Mulai Order</a
                        >
                    @endauth
                </div>
                <div class="flex items-center md:hidden">
                    <button
                        @click="openMobile = !openMobile"
                        class="text-slate-600 hover:text-blue-600 focus:outline-none"
                    >
                        <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path
                                x-show="!openMobile"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M4 6h16M4 12h16M4 18h16"
                            />
                            <path
                                x-show="openMobile"
                                stroke-linecap="round"
                                stroke-linejoin="round"
                                stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"
                            />
                        </svg>
                    </button>
                </div>
            </div>
        </div>

        <div
            x-show="openMobile"
            x-transition
            class="md:hidden bg-white border-b border-slate-100 px-4 pt-2 pb-4 space-y-2"
        >
            <a href="/#fitur" class="block py-2 text-slate-600">Fitur</a>
            <a href="/#layanan" class="block py-2 text-slate-600">Layanan</a>
            <div class="border-t border-slate-100 my-2 pt-2"></div>

            @auth
                <div class="px-2 py-1 bg-slate-50 rounded-xl mb-2">
                    <p class="text-xs text-slate-400">Akun Anda</p>
                    <p class="text-sm font-bold text-slate-800">{{ Auth::user()->name }}</p>
                </div>
                <a href="#" class="block py-2 text-sm text-slate-600"
                    >🔑 Ubah Password</a
                >
                <a href="#" class="block py-2 text-sm text-slate-600"
                    >📜 Histori Joki</a
                >
                <form action="{{ route('logout') }}" method="POST" class="pt-2">
                    @csrf
                    <button
                        type="submit"
                        class="w-full text-left text-sm text-red-600 font-semibold"
                    >
                        🚪 Keluar Sistem
                    </button>
                </form>
            @else
                <a href="/login" class="block py-2 text-slate-600">Masuk</a>
                <a
                    href="/register"
                    class="block text-center bg-blue-600 text-white px-4 py-2 rounded-xl"
                    >Mulai Order</a
                >
            @endauth
        </div>
    </nav>
    <main>
        @yield ('content')
    </main>

    <footer class="bg-slate-950 text-slate-400 py-12 mt-20">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <p class="text-sm">&copy; 2026 Jokikan. All rights reserved.</p>
        </div>
    </footer>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script>
        AOS.init({
            duration: 1000,
            once: true,
            offset: 120,
        });
    </script>
</body>
</html>
