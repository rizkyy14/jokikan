@extends ('layouts.guest')

@section ('content')
    <div
        class="min-h-screen flex flex-col justify-center items-center px-4 bg-slate-50"
    >
        <div
            class="w-full max-w-md bg-white p-8 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50"
        >
            <div class="text-center mb-6">
                <h2 class="text-2xl font-black text-slate-800">
                    Mulai Gabung Jokikan
                </h2>
                <p class="text-sm text-slate-400 mt-1">Daftar akun untuk mulai order tugas & kodinganmu.</p>
            </div>

            @if ($errors->any())
                <div
                    class="p-3 mb-4 bg-red-50 text-red-600 rounded-xl text-xs font-semibold"
                >
                    @foreach ($errors->all() as $error)
                        <p>• {{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form
                action="{{ route('register') }}"
                method="POST"
                class="space-y-4"
            >
                @csrf
                <div>
                    <label
                        class="block text-xs font-bold text-slate-600 uppercase mb-1"
                        >Nama Lengkap</label
                    >
                    <input
                        type="text"
                        name="name"
                        value="{{ old('name') }}"
                        required
                        class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>
                <div>
                    <label
                        class="block text-xs font-bold text-slate-600 uppercase mb-1"
                        >Email</label
                    >
                    <input
                        type="email"
                        name="email"
                        value="{{ old('email') }}"
                        required
                        class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>
                <div>
                    <label
                        class="block text-xs font-bold text-slate-600 uppercase mb-1"
                        >Password</label
                    >
                    <input
                        type="password"
                        name="password"
                        required
                        class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>
                <div>
                    <label
                        class="block text-xs font-bold text-slate-600 uppercase mb-1"
                        >Konfirmasi Password</label
                    >
                    <input
                        type="password"
                        name="password_confirmation"
                        required
                        class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-2 focus:ring-blue-500"
                    />
                </div>
                <button
                    type="submit"
                    class="w-full bg-blue-600 text-white font-bold text-sm py-2.5 rounded-xl hover:bg-blue-700 transition shadow-lg shadow-blue-500/20"
                >
                    Daftar Sekarang
                </button>
            </form>

            <p class="text-xs text-slate-400 text-center mt-6">Sudah punya akun? <a href="/login" class="text-blue-600 font-bold hover:underline">Login disini</a></p>
        </div>
    </div>
@endsection
