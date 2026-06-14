@extends ('layouts.guest')

@section ('content')
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-10">
        <div
            class="bg-gradient-to-r from-blue-600 to-indigo-700 rounded-3xl p-6 sm:p-10 text-white shadow-xl shadow-blue-100 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-6"
            data-aos="fade-down"
        >
            <div>
                <span
                    class="bg-white/20 text-white text-xs font-semibold px-3 py-1 rounded-full uppercase tracking-wider"
                >
                    Akses Mode: {{ ucfirst($role) }}
                </span>
                <h1
                    class="text-2xl sm:text-4xl font-extrabold mt-2 tracking-tight"
                >
                    Selamat Datang, {{ Auth::user()->name }}! 👋
                </h1>
                <p class="text-blue-100 mt-2 text-sm sm:text-base">Aktivitas dan monitoring platform <span class="font-bold">Jokikan</span> kamu ada di sini.</p>
            </div>
            <div>
                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button
                        type="submit"
                        class="bg-white/10 hover:bg-white/20 border border-white/20 px-5 py-2.5 rounded-xl text-sm font-semibold transition-colors"
                    >
                        Keluar Sistem
                    </button>
                </form>
            </div>
        </div>

        <div class="mt-10" data-aos="fade-up" data-aos-delay="100">
            @if ($role == 'customer')
                <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4"
                    >
                        <div
                            class="p-3 rounded-xl bg-blue-50 text-blue-600 text-2xl"
                        >
                            📦
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Total Pesanan</p>
                            <h3 class="text-2xl font-bold text-slate-800">
                                0 Tugas
                            </h3>
                        </div>
                    </div>
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4"
                    >
                        <div
                            class="p-3 rounded-xl bg-amber-50 text-amber-600 text-2xl"
                        >
                            ⏳
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Sedang Diproses</p>
                            <h3 class="text-2xl font-bold text-slate-800">
                                0 Tugas
                            </h3>
                        </div>
                    </div>
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm flex items-center space-x-4"
                    >
                        <div
                            class="p-3 rounded-xl bg-emerald-50 text-emerald-600 text-2xl"
                        >
                            ✅
                        </div>
                        <div>
                            <p class="text-sm text-slate-500 font-medium">Selesai Dikerjakan</p>
                            <h3 class="text-2xl font-bold text-slate-800">
                                0 Tugas
                            </h3>
                        </div>
                    </div>
                </div>
                <div
                    class="mt-8 bg-white p-6 rounded-2xl border border-slate-100 shadow-sm text-center py-12"
                >
                    <span class="text-4xl">🛒</span>
                    <h3 class="text-lg font-bold text-slate-800 mt-4">
                        Kamu Belum Memiliki Pesanan Joki
                    </h3>
                    <p class="text-slate-500 text-sm mt-1">Punya tugas kuliah mepet deadline? Yuk buat pesanan pertamamu sekarang.</p>
                    <div class="mt-6">
                        <a
                            href="#"
                            class="bg-blue-600 text-white px-5 py-2.5 rounded-xl text-sm font-semibold hover:bg-blue-700 transition"
                        >
                            + Buat Pesanan Baru
                        </a>
                    </div>
                </div>

            @elseif ($role == 'joki')
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm"
                    >
                        <h3 class="font-bold text-lg text-slate-800">
                            🛠️ Tugas yang Kamu Pegang
                        </h3>
                        <p class="text-slate-500 text-sm mt-1">Daftar pesanan aktif milik customer yang sedang kamu kerjakan.</p>
                        <div
                            class="mt-4 p-4 bg-slate-50 rounded-xl text-center text-sm text-slate-500"
                        >
                            Belum ada tugas aktif yang kamu ambil.
                        </div>
                    </div>
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm"
                    >
                        <h3 class="font-bold text-lg text-slate-800">
                            📢 Etalase Tugas Baru
                        </h3>
                        <p class="text-slate-500 text-sm mt-1">Tugas-tugas dari customer yang baru masuk dan butuh pengerja.</p>
                        <div
                            class="mt-4 p-4 bg-slate-50 rounded-xl text-center text-sm text-slate-500"
                        >
                            Belum ada tugas baru yang tersedia saat ini.
                        </div>
                    </div>
                </div>

            @elseif ($role == 'admin')
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6"
                >
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm"
                    >
                        <p class="text-sm text-slate-500 font-medium">Total Pendapatan</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1">
                            Rp 0
                        </h3>
                    </div>
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm"
                    >
                        <p class="text-sm text-slate-500 font-medium">Verifikasi Pembayaran</p>
                        <h3 class="text-2xl font-bold text-amber-500 mt-1">
                            0 Transaksi
                        </h3>
                    </div>
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm"
                    >
                        <p class="text-sm text-slate-500 font-medium">Total Tim Joki</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1">
                            1 Orang
                        </h3>
                    </div>
                    <div
                        class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm"
                    >
                        <p class="text-sm text-slate-500 font-medium">Total Klien Terdaftar</p>
                        <h3 class="text-2xl font-bold text-slate-800 mt-1">
                            1 Orang
                        </h3>
                    </div>
                </div>
            @endif
        </div>
    </div>
@endsection
