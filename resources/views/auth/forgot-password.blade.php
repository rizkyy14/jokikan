@extends ('layouts.guest')

@section ('content')
    <div
        class="min-h-[80vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8"
        x-data="{ method: 'email' }"
    >
        <div class="sm:mx-auto w-full max-w-md" data-aos="fade-down">
            <h2
                class="mt-6 text-center text-3xl font-extrabold text-slate-900 tracking-tight"
            >
                Pemulihan <span class="text-blue-600">Kata Sandi</span>
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Ingat password kamu?
                <a
                    href="/login"
                    class="font-medium text-blue-600 hover:text-blue-500 transition"
                    >Kembali ke Halaman Login</a
                >
            </p>
        </div>

        <div
            class="mt-8 sm:mx-auto w-full max-w-md"
            data-aos="zoom-in"
            data-aos-delay="100"
        >
            <div
                class="bg-white py-8 px-4 shadow-xl shadow-slate-100 rounded-3xl border border-slate-100 sm:px-10"
            >
                <div class="flex bg-slate-50 p-1.5 rounded-2xl mb-6">
                    <button
                        @click="method = 'email'"
                        :class="method === 'email'
                            ? 'bg-white text-blue-600 shadow-sm'
                            : 'text-slate-500 hover:text-slate-800'"
                        class="w-full text-center py-2 text-sm font-semibold rounded-xl transition duration-200"
                    >
                        ✉️ Lewat Email
                    </button>
                    <button
                        @click="method = 'admin'"
                        :class="method === 'admin'
                            ? 'bg-white text-blue-600 shadow-sm'
                            : 'text-slate-500 hover:text-slate-800'"
                        class="w-full text-center py-2 text-sm font-semibold rounded-xl transition duration-200"
                    >
                        💬 Hubungi Admin
                    </button>
                </div>

                <div
                    x-show="method === 'email'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                >
                    <p class="text-slate-500 text-sm mb-6 leading-relaxed">Masukkan email terdaftar akun Jokikan kamu. Kami akan mengirimkan link instruksi pembuatan password baru.</p>
                    @if (session('status'))
                        <div
                            class="mb-4 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-xl text-sm animate-pulse"
                        >
                            {{ session('status') }}
                        </div>
                    @endif

                    <form
                        class="space-y-6"
                        action="/forgot-password"
                        method="POST"
                    >
                        @csrf
                        <div>
                            <label
                                for="email_reset"
                                class="block text-sm font-medium text-slate-700"
                                >Email Akun</label
                            >
                            <div class="mt-1">
                                <input
                                    id="email_reset"
                                    name="email"
                                    type="email"
                                    required
                                    class="appearance-none block w-full px-4 py-3 border border-slate-200 rounded-xl shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors"
                                    placeholder="contoh: rizky@gmail.com"
                                />
                            </div>
                        </div>

                        <div>
                            <button
                                type="submit"
                                class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md shadow-blue-100 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none transition-all hover:-translate-y-0.5"
                            >
                                Kirim Link Pemulihan
                            </button>
                        </div>
                    </form>
                </div>

                <div
                    x-show="method === 'admin'"
                    x-transition:enter="transition ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-2"
                >
                    <p class="text-slate-500 text-sm mb-6 leading-relaxed">Mengalami kendala teknis atau lupa email akun? Tim IT Support <span class="font-bold">Jokikan</span> siap membantu mereset password kamu secara manual dalam hitungan menit.</p>

                    <a
                        href="https://wa.me/6281234567890?text=Halo%20Admin%20Jokikan,%20saya%20lupa%20password%20akun%20saya.%20Mohon%20bantuannya%20untuk%20proses%20reset."
                        target="_blank"
                        class="w-full flex items-center justify-center space-x-2 py-3 px-4 border border-transparent rounded-xl shadow-md shadow-emerald-100 text-sm font-semibold text-white bg-emerald-600 hover:bg-emerald-700 focus:outline-none transition-all hover:-translate-y-0.5 text-center"
                    >
                        <span>🟩</span>
                        <span>Hubungi CS via WhatsApp</span>
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection
