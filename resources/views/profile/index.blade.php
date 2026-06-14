@extends ('layouts.guest')

@section ('content')
    <div
        class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
        x-data="{ activeTab: 'akun' }"
    >
        <div
            class="bg-white rounded-3xl p-6 border border-slate-100 shadow-xl shadow-slate-100/50 flex flex-col sm:flex-row items-center gap-6"
            data-aos="fade-down"
        >
            <div
                class="w-20 h-20 rounded-2xl bg-gradient-to-tr from-blue-600 to-indigo-600 flex items-center justify-center text-white font-extrabold text-3xl shadow-lg shadow-blue-200"
            >
                {{ strtoupper(substr(Auth::user()->name, 0, 1)) }}
            </div>
            <div class="text-center sm:text-left">
                <h1 class="text-2xl font-bold text-slate-900">
                    {{ Auth::user()->name }}
                </h1>
                <p class="text-slate-500 text-sm mt-1">{{ Auth::user()->email }}</p>
                <span
                    class="inline-block mt-3 bg-blue-50 text-blue-600 text-xs font-bold px-3 py-1 rounded-full uppercase tracking-wider"
                >
                    {{ Auth::user()->role_id == 1 ? 'Admin Sistem' : (Auth::user()->role_id == 2 ? 'Tim Joki' : 'Pelanggan / Klien') }}
                </span>
            </div>
        </div>

        @if (session('success'))
            <div
                class="mt-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-xl text-sm font-medium shadow-sm animate-fade-in"
                data-aos="fade-right"
            >
                🎉 {{ session('success') }}
            </div>
        @endif

        @if ($errors->any())
            <div
                class="mt-6 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl text-sm shadow-sm"
                data-aos="fade-right"
            >
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div
            class="flex border-b border-slate-200 mt-10 gap-6 text-sm font-semibold"
            data-aos="fade-up"
        >
            <button
                @click="activeTab = 'akun'"
                :class="activeTab === 'akun'
                    ? 'text-blue-600 border-b-2 border-blue-600 pb-3'
                    : 'text-slate-400 hover:text-slate-600 pb-3'"
                class="transition-all duration-200"
            >
                👤 Detail Akun
            </button>
            <button
                @click="activeTab = 'security'"
                :class="activeTab === 'security'
                    ? 'text-blue-600 border-b-2 border-blue-600 pb-3'
                    : 'text-slate-400 hover:text-slate-600 pb-3'"
                class="transition-all duration-200"
            >
                🔒 Keamanan & Password
            </button>
        </div>

        <div
            class="mt-8 bg-white rounded-3xl p-6 sm:p-8 border border-slate-100 shadow-sm"
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <div
                x-show="activeTab === 'akun'"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4"
            >
                <h3 class="text-lg font-bold text-slate-900 mb-6">
                    Informasi Profil
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-400 uppercase tracking-wider"
                            >Nama Lengkap</label
                        >
                        <p class="mt-2 text-sm font-semibold text-slate-800 bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">{{ Auth::user()->name }}</p>
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-400 uppercase tracking-wider"
                            >Alamat Email</label
                        >
                        <p class="mt-2 text-sm font-semibold text-slate-800 bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">{{ Auth::user()->email }}</p>
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-400 uppercase tracking-wider"
                            >Nomor WhatsApp</label
                        >
                        <p class="mt-2 text-sm font-semibold text-slate-800 bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">{{ Auth::user()->phone_number ?? 'Belum diatur' }}</p>
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-400 uppercase tracking-wider"
                            >Tanggal Terdaftar</label
                        >
                        <p class="mt-2 text-sm font-semibold text-slate-800 bg-slate-50 px-4 py-3 rounded-xl border border-slate-100">{{ Auth::user()->created_at->format('d M Y') }}</p>
                    </div>
                </div>
            </div>

            <div
                x-show="activeTab === 'security'"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 translate-y-4"
            >
                <h3 class="text-lg font-bold text-slate-900 mb-2">
                    Perbarui Kata Sandi
                </h3>
                <p class="text-xs text-slate-400 mb-6">Pastikan akun kamu menggunakan password yang kuat demi menjaga keamanan transaksi joki tugas.</p>

                <form
                    action="{{ route('profile.change-password') }}"
                    method="POST"
                    class="space-y-6 max-w-md"
                >
                    @csrf

                    <div>
                        <label
                            for="current_password"
                            class="block text-sm font-medium text-slate-700"
                            >Password Sekarang</label
                        >
                        <input
                            type="password"
                            id="current_password"
                            name="current_password"
                            required
                            class="mt-1 block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                            placeholder="••••••••"
                        />
                        <div class="mt-1.5 text-right">
                            <a
                                href="/forgot-password"
                                class="text-xs font-semibold text-blue-600 hover:text-blue-500 transition-colors"
                            >
                                Lupa password saat ini?
                            </a>
                        </div>
                    </div>

                    <div>
                        <label
                            for="new_password"
                            class="block text-sm font-medium text-slate-700"
                            >Password Baru</label
                        >
                        <input
                            type="password"
                            id="new_password"
                            name="password"
                            required
                            class="mt-1 block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                            placeholder="Minimal 8 karakter"
                        />
                    </div>

                    <div>
                        <label
                            for="new_password_confirmation"
                            class="block text-sm font-medium text-slate-700"
                            >Konfirmasi Password Baru</label
                        >
                        <input
                            type="password"
                            id="new_password_confirmation"
                            name="password_confirmation"
                            required
                            class="mt-1 block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                            placeholder="Ulangi password baru"
                        />
                    </div>

                    <div class="pt-2">
                        <button
                            type="submit"
                            class="w-full sm:w-auto bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold text-sm hover:bg-blue-700 shadow-md shadow-blue-100 transition-all hover:-translate-y-0.5"
                        >
                            Simpan Password Baru
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
