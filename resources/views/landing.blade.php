@extends ('layouts.guest')

@section ('content')
    @if (session('success'))
        <div
            class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-4"
            data-aos="fade-down"
        >
            <div
                class="bg-emerald-50 border border-emerald-100 rounded-2xl p-4 shadow-md shadow-emerald-100/50 flex items-start gap-3"
            >
                <div
                    class="w-8 h-8 rounded-xl bg-emerald-500 flex-shrink-0 flex items-center justify-center text-white font-bold text-sm"
                >
                    ✓
                </div>
                <div>
                    <h4 class="font-bold text-slate-900 text-sm">
                        Berhasil Mengajukan Tugas!
                    </h4>
                    <p class="text-emerald-700 text-xs mt-0.5 leading-relaxed">{{ session('success') }}</p>
                </div>
            </div>
        </div>
    @endif
    <!-- HERO SECTION -->
    <section
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pt-16 pb-24 grid grid-cols-1 md:grid-cols-2 gap-12 items-center"
    >
        <div data-aos="fade-right">
            <span
                class="bg-blue-50 text-blue-600 text-xs font-semibold px-3 py-1.5 rounded-full uppercase"
                >Website, App, Dokumen</span
            >
            <h1
                class="text-4xl sm:text-6xl font-extrabold text-slate-900 tracking-tight mt-4 leading-tight"
            >
                Tugas Numpuk? <br /><span class="text-blue-600">Jokikan</span>
                Aja!
            </h1>
            <p class="text-lg text-slate-600 mt-6 leading-relaxed">Platform andalan buat kamu yang pengen dapet nilai maksimal tanpa stress. Dikerjakan oleh tim ahli terpercaya, amanah, dan selesai tepat waktu.</p>
            <div class="mt-8 flex flex-wrap gap-4">
                @auth
                    <!-- Jika sudah login, tombol mengarah langsung ke form order -->
                    <a
                        href="/orders/create"
                        class="bg-blue-600 text-white px-8 py-3.5 rounded-xl font-semibold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5"
                    >
                        + Pesan Joki Sekarang
                    </a>
                @else
                    <!-- Jika belum login -->
                    <a
                        href="/register"
                        class="bg-blue-600 text-white px-8 py-3.5 rounded-xl font-semibold hover:bg-blue-700 shadow-lg shadow-blue-200 transition-all hover:-translate-y-0.5"
                    >
                        Pesan Sekarang
                    </a>
                @endauth
                <a
                    href="#layanan"
                    class="bg-white border border-slate-200 text-slate-700 px-8 py-3.5 rounded-xl font-semibold hover:bg-slate-50 transition-all"
                    >Lihat Layanan</a
                >
            </div>
        </div>
        <!-- Ilustrasi / Visual Interaktif -->
        <div data-aos="fade-left" class="relative flex justify-center">
            <div
                class="w-72 h-72 sm:w-96 sm:h-96 bg-gradient-to-tr from-blue-500 to-amber-400 rounded-3xl rotate-6 absolute opacity-20 blur-xl"
            ></div>
            <div
                class="relative bg-white border border-slate-100 shadow-2xl rounded-3xl p-6 max-w-sm hover:rotate-2 transition-transform duration-500"
            >
                <div class="flex items-center space-x-4">
                    <div
                        class="w-12 h-12 rounded-full bg-amber-100 flex items-center justify-center text-amber-500 font-bold"
                    >
                        🔥
                    </div>
                    <div>
                        <h4 class="font-bold text-slate-900">
                            Order Masuk Terbaru
                        </h4>
                        <p class="text-xs text-slate-500">2 Menit yang lalu</p>
                    </div>
                </div>
                <div
                    class="mt-4 p-4 bg-slate-50 rounded-xl border border-slate-100"
                >
                    <p class="text-sm font-medium text-slate-700">"Tolong buatkan website E-Commerce CRUD dengan Laravel & Tailwind, deadline besok sore!"</p>
                </div>
                <div class="mt-4 flex justify-between items-center text-xs">
                    <span
                        class="text-emerald-500 font-semibold bg-emerald-50 px-2.5 py-1 rounded-full"
                        >Status: Diproses Joki</span
                    >
                    <span class="font-bold text-slate-800">Rp 350.000</span>
                </div>
            </div>
        </div>
    </section>
    <!-- FITUR UTAMA / KEUNGGULAN (Section 2) -->
    <section id="fitur" class="bg-white py-20 border-y border-slate-100">
        <div class="max-w-7xl mx-auto px-4 text-center">
            <h2
                class="text-3xl font-bold tracking-tight text-slate-900"
                data-aos="fade-up"
            >
                Kenapa Harus Memilih Jokikan?
            </h2>
            <p class="text-slate-500 mt-2" data-aos="fade-up" data-aos-delay="100">Kami menawarkan sistem yang transparan dan aman demi kenyamanan tugas kuliahmu.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-8 mt-12">
                <div
                    class="p-8 rounded-2xl bg-slate-50 border border-slate-100 text-left hover:shadow-xl transition duration-300"
                    data-aos="fade-up"
                    data-aos-delay="200"
                >
                    <div
                        class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl mb-6"
                    >
                        🔒
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">
                        Privasi Aman 100%
                    </h3>
                    <p class="text-slate-600 mt-2 text-sm leading-relaxed">Data diri pelanggan dan detail kampus dirahasiakan rapat-rapat. Joki kamu gak bakal tahu siapa kamu.</p>
                </div>
                <div
                    class="p-8 rounded-2xl bg-slate-50 border border-slate-100 text-left hover:shadow-xl transition duration-300"
                    data-aos="fade-up"
                    data-aos-delay="300"
                >
                    <div
                        class="w-12 h-12 rounded-xl bg-amber-100 text-amber-600 flex items-center justify-center text-xl mb-6"
                    >
                        ⚡
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">
                        Pengerjaan Kilat
                    </h3>
                    <p class="text-slate-600 mt-2 text-sm leading-relaxed">Punya deadline mepet hitungan jam? Tim joki ahli kami siap bergerak cepat menyelesaikan tugasmu.</p>
                </div>
                <div
                    class="p-8 rounded-2xl bg-slate-50 border border-slate-100 text-left hover:shadow-xl transition duration-300"
                    data-aos="fade-up"
                    data-aos-delay="400"
                >
                    <div
                        class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl mb-6"
                    >
                        💎
                    </div>
                    <h3 class="text-xl font-bold text-slate-900">
                        Garansi Revisi
                    </h3>
                    <p class="text-slate-600 mt-2 text-sm leading-relaxed">Hasil tugas tidak sesuai instruksi dosen? Tenang, kamu dapet hak revisi gratis sampai tugasmu dinilai bener.</p>
                </div>
            </div>
        </div>
    </section>
    <!-- LAYANAN KATEGORI (Section 3 - Menggunakan data statis/bisa dinamis) -->
    <section id="layanan" class="py-20">
        <div class="max-w-7xl mx-auto px-4">
            <div
                class="text-center md:text-left md:flex justify-between items-end"
            >
                <div data-aos="fade-right">
                    <h2
                        class="text-3xl font-bold tracking-tight text-slate-900"
                    >
                        Kategori Tugas yang Bisa Di-joki
                    </h2>
                    <p class="text-slate-500 mt-2">Daftar bidang keahlian yang dikuasai oleh tim pengerja Jokikan.</p>
                </div>
                <a
                    href="/register"
                    class="hidden md:inline-block bg-slate-900 text-white px-6 py-2.5 rounded-xl font-medium text-sm hover:bg-slate-800"
                    data-aos="fade-left"
                    >Lihat Semua Kategori</a
                >
            </div>

            <div
                class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6 mt-12"
            >
                <!-- Card 1 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:-translate-y-1 transition duration-300"
                    data-aos="zoom-in"
                    data-aos-delay="100"
                >
                    <span class="text-3xl">💻</span>
                    <h3 class="font-bold text-lg text-slate-900 mt-4">
                        Web Development
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Laravel, CodeIgniter, Native PHP, CRUD MySQL.</p>
                </div>
                <!-- Card 2 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:-translate-y-1 transition duration-300"
                    data-aos="zoom-in"
                    data-aos-delay="200"
                >
                    <span class="text-3xl">📱</span>
                    <h3 class="font-bold text-lg text-slate-900 mt-4">
                        Mobile Applications
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Flutter, Dart, Android Studio, Kotlin.</p>
                </div>
                <!-- Card 3 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:-translate-y-1 transition duration-300"
                    data-aos="zoom-in"
                    data-aos-delay="300"
                >
                    <span class="text-3xl">📝</span>
                    <h3 class="font-bold text-lg text-slate-900 mt-4">
                        Makalah & Jurnal
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Karya ilmiah, review jurnal, format APA/IEEE.</p>
                </div>
                <!-- Card 4 -->
                <div
                    class="bg-white p-6 rounded-2xl border border-slate-100 shadow-sm hover:-translate-y-1 transition duration-300"
                    data-aos="zoom-in"
                    data-aos-delay="400"
                >
                    <span class="text-3xl">📊</span>
                    <h3 class="font-bold text-lg text-slate-900 mt-4">
                        Data Analysis
                    </h3>
                    <p class="text-xs text-slate-500 mt-1">Olah data SPSS, Excel makro, Python data science.</p>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-slate-900 py-20 overflow-hidden">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-12">
                <span
                    class="text-blue-500 text-xs font-bold uppercase tracking-widest bg-blue-500/10 px-4 py-1.5 rounded-full border border-blue-500/20"
                    >Testimoni Pelanggan</span
                >
                <h2 class="text-3xl font-black text-white tracking-tight mt-3">
                    Kata Mereka Tentang Jokikan
                </h2>
                <p class="text-slate-400 text-sm mt-2 max-w-xl mx-auto">Ulasan jujur dari mahasiswa yang tugas kuliah dan kodingannya berhasil diselesaikan oleh tim joki ahli kami.</p>
            </div>

            @if ($testimonials->isEmpty())
                <div class="text-center text-slate-500 italic text-sm">
                    Belum ada testimoni bintang lima saat ini.
                </div>
            @else
                <div
                    x-data="{ 
                activeSlide: 0, 
                perPage: window.innerWidth < 768 ? 1 : (window.innerWidth < 1024 ? 2 : 3),
                totalSlides: {{ count($testimonials) }},
                maxScroll() { return this.totalSlides - this.perPage }
            }"
                    x-init="
                        window.addEventListener('resize', () => {
                            perPage =
                                window.innerWidth < 768
                                    ? 1
                                    : window.innerWidth < 1024
                                      ? 2
                                      : 3;
                        })
                    "
                    class="relative px-4"
                >
                    <div class="overflow-hidden">
                        <div
                            class="flex transition-transform duration-500 ease-out gap-6"
                            :style="'transform: translateX(-' +
                            activeSlide * (100 / perPage) +
                            '%)'"
                        >
                            @foreach ($testimonials as $t)
                                <div
                                    class="w-full sm:w-[calc(50%-12px)] lg:w-[calc(33.333%-16px)] shrink-0 bg-slate-800/50 p-6 rounded-3xl border border-slate-700/50 flex flex-col justify-between backdrop-blur-sm"
                                >
                                    <div>
                                        <div
                                            class="flex gap-1 text-amber-400 text-sm mb-4"
                                        >
                                            @for ($i = 1; $i <= $t->rating; $i++)
                                                ⭐
                                            @endfor
                                        </div>
                                        <p class="text-slate-300 text-sm italic leading-relaxed">"{{ $t->comment }}"</p>
                                    </div>

                                    <div
                                        class="flex items-center gap-3 mt-6 pt-4 border-t border-slate-700/40"
                                    >
                                        <div
                                            class="w-9 h-9 rounded-xl bg-blue-600 font-bold text-white flex items-center justify-center uppercase text-sm shadow-md shadow-blue-600/20"
                                        >
                                            {{ substr($t->user->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <h4
                                                class="text-white text-xs font-bold"
                                            >
                                                {{ $t->user->name }}
                                            </h4>
                                            <span
                                                class="text-[10px] text-slate-500 font-medium uppercase tracking-wider"
                                                >Verified Client</span
                                            >
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <div class="flex justify-center gap-3 mt-10">
                        <button
                            @click="
                                if (activeSlide > 0) {
                                    activeSlide--;
                                }
                            "
                            :class="activeSlide === 0
                                ? 'opacity-30 cursor-not-allowed bg-slate-800 text-slate-500'
                                : 'bg-slate-700 text-white hover:bg-slate-600'"
                            class="w-10 h-10 rounded-full flex items-center justify-center font-bold text-lg transition duration-200 shadow-md cursor-pointer"
                        >
                            ←
                        </button>

                        <button
                            @click="
                                if (activeSlide < maxScroll()) {
                                    activeSlide++;
                                } else {
                                    activeSlide = 0;
                                }
                            "
                            class="w-10 h-10 rounded-full bg-slate-700 text-white hover:bg-slate-600 flex items-center justify-center font-bold text-lg transition duration-200 shadow-md cursor-pointer"
                        >
                            →
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>
    <section class="py-20 bg-slate-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <span
                    class="text-blue-600 text-xs font-bold uppercase tracking-widest bg-blue-50 px-4 py-1.5 rounded-full border border-blue-100"
                    >Tim Ahli Kami</span
                >
                <h2 class="text-3xl font-black text-slate-900 mt-3">
                    Kenali Para Expert Yang Mengerjakan Tugasmu
                </h2>
                <p class="text-slate-500 text-sm mt-2 max-w-xl mx-auto">Kodinganmu ditangani langsung oleh mahasiswa tingkat akhir dan praktisi berpengalaman yang menguasai berbagai teknologi terkini.</p>
            </div>

            @if ($workers->isEmpty())
                <div class="text-center text-slate-400 italic text-sm">
                    Belum ada tim worker yang terdaftar.
                </div>
            @else
                <div
                    class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8"
                >
                    @foreach ($workers as $worker)
                        <div
                            class="bg-white rounded-3xl border border-slate-100 p-6 text-center shadow-xl shadow-slate-200/50 hover:-translate-y-2 transition duration-300 group"
                        >
                            <div class="relative w-24 h-24 mx-auto mb-4">
                                @if ($worker->avatar)
                                    <img
                                        src="{{ asset('storage/' . $worker->avatar) }}"
                                        alt="{{ $worker->name }}"
                                        class="w-full h-full object-cover rounded-2xl shadow-md border-2 border-white group-hover:border-blue-500 transition"
                                    />
                                @else
                                    <div
                                        class="w-full h-full rounded-2xl bg-gradient-to-br from-blue-500 to-indigo-600 text-white font-black text-2xl flex items-center justify-center uppercase shadow-lg shadow-blue-500/20 group-hover:scale-105 transition duration-300"
                                    >
                                        {{ substr($worker->name, 0, 2) }}
                                    </div>
                                @endif
                                <span
                                    class="absolute bottom-0 right-0 w-4 h-4 bg-emerald-500 border-2 border-white rounded-full"
                                    title="Online Ready"
                                ></span>
                            </div>

                            <h4
                                class="font-bold text-slate-900 text-base leading-snug"
                            >
                                {{ $worker->name }}
                            </h4>
                            <span
                                class="inline-block text-[10px] bg-slate-100 text-slate-500 font-bold px-2 py-0.5 rounded-md uppercase mt-1"
                            >
                                ID: JKR-{{ $worker->id }}
                            </span>

                            <div class="mt-4 pt-4 border-t border-slate-100">
                                <span
                                    class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider mb-1.5"
                                    >Spesialisasi Koding:</span
                                >

                                <div
                                    class="flex flex-wrap justify-center gap-1.5"
                                >
                                    @foreach (explode(',', $worker->skills ?? 'Generalist') as $skill)
                                        <span
                                            class="bg-blue-50 text-blue-600 text-[10px] font-bold px-2.5 py-1 rounded-lg border border-blue-100"
                                        >
                                            {{ trim($skill) }}
                                        </span>
                                    @endforeach
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            @endif
        </div>
    </section>
    <section id="kontak" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 items-center">
                <div>
                    <span
                        class="text-blue-600 text-xs font-bold uppercase tracking-widest"
                        >Hubungi Kami</span
                    >
                    <h2 class="text-3xl font-black text-slate-900 mt-2">
                        Butuh Bantuan Lebih Lanjut?
                    </h2>
                    <p class="text-slate-500 text-sm mt-4 mb-8">Tim support kami siap membantu menjawab pertanyaan kamu terkait layanan joki koding atau progres tugasmu setiap hari kerja.</p>

                    <div class="space-y-6">
                        <div class="flex items-start gap-4">
                            <div
                                class="bg-blue-50 p-3 rounded-xl text-blue-600"
                            >
                                📍
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">
                                    Alamat Kantor
                                </h4>
                                <p class="text-sm text-slate-500">Jl. Koding No. 123, Medan, Sumatera Utara, Indonesia</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="bg-emerald-50 p-3 rounded-xl text-emerald-600"
                            >
                                📱
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">
                                    WhatsApp Support
                                </h4>
                                <p class="text-sm text-slate-500">+62 812 3456 7890</p>
                            </div>
                        </div>
                        <div class="flex items-start gap-4">
                            <div
                                class="bg-purple-50 p-3 rounded-xl text-purple-600"
                            >
                                📧
                            </div>
                            <div>
                                <h4 class="font-bold text-slate-900">Email</h4>
                                <p class="text-sm text-slate-500">support@jokikan.com</p>
                            </div>
                        </div>
                    </div>
                </div>

                <div
                    class="h-[400px] w-full rounded-3xl overflow-hidden shadow-2xl border border-slate-100"
                >
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d127242.0638531122!2d98.5925345!3d3.5951939!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x303131d9d44c8d23%3A0x8973523c8d19859!2sMedan%2C%20Kota%20Medan%2C%20Sumatera%20Utara!5e0!3m2!1sid!2sid!4v1690000000000!5m2!1sid!2sid"
                        width="100%"
                        height="100%"
                        style="border: 0"
                        allowfullscreen=""
                        loading="lazy"
                        referrerpolicy="no-referrer-when-downgrade"
                    >
                    </iframe>
                </div>
            </div>
        </div>
    </section>
@endsection
