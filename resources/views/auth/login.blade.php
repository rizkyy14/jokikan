@extends ('layouts.guest')

@section ('content')
    <div
        class="min-h-[80vh] flex flex-col justify-center py-12 sm:px-6 lg:px-8"
    >
        <div class="sm:mx-auto w-full max-w-md" data-aos="fade-down">
            <h2
                class="mt-6 text-center text-3xl font-extrabold text-slate-900 tracking-tight"
            >
                Masuk ke Akun <span class="text-blue-600">Jokikan</span>
            </h2>
            <p class="mt-2 text-center text-sm text-slate-600">
                Belum punya akun?
                <a
                    href="#"
                    class="font-medium text-blue-600 hover:text-blue-500"
                    >Hubungi Admin untuk registrasi</a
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
                @if ($errors->any())
                    <div
                        class="mb-4 p-4 bg-red-50 border-l-4 border-red-500 text-red-700 rounded-xl text-sm"
                    >
                        @foreach ($errors->all() as $error)
                            <p>{{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <form class="space-y-6" action="/login" method="POST">
                    @csrf
                    <div>
                        <label
                            for="email"
                            class="block text-sm font-medium text-slate-700"
                            >Email Kampus / Akun</label
                        >
                        <div class="mt-1">
                            <input
                                id="email"
                                name="email"
                                type="email"
                                autocomplete="email"
                                required
                                value="{{ old('email') }}"
                                class="appearance-none block w-full px-4 py-3 border border-slate-200 rounded-xl shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors"
                                placeholder="contoh: rizky@gmail.com"
                            />
                        </div>
                    </div>

                    <div>
                        <label
                            for="password"
                            class="block text-sm font-medium text-slate-700"
                            >Password</label
                        >
                        <div class="mt-1">
                            <input
                                id="password"
                                name="password"
                                type="password"
                                autocomplete="current-password"
                                required
                                class="appearance-none block w-full px-4 py-3 border border-slate-200 rounded-xl shadow-sm placeholder-slate-400 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm transition-colors"
                                placeholder="••••••••"
                            />
                        </div>
                    </div>

                    <div class="flex items-center justify-between text-sm">
                        <div class="flex items-center">
                            <input
                                id="remember_me"
                                name="remember"
                                type="checkbox"
                                class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded"
                            />
                            <label
                                for="remember_me"
                                class="ml-2 block text-slate-900"
                                >Ingat Saya</label
                            >
                        </div>
                        <a
                            href="/forgot-password"
                            class="font-medium text-blue-600 hover:text-blue-500"
                            >Lupa Password?</a
                        >
                    </div>

                    <div>
                        <button
                            type="submit"
                            class="w-full flex justify-center py-3 px-4 border border-transparent rounded-xl shadow-md shadow-blue-100 text-sm font-semibold text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 transition-all hover:-translate-y-0.5"
                        >
                            Masuk Sistem
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
