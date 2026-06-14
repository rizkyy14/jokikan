@extends ('layouts.guest')

@section ('content')
    <div class="max-w-3xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div class="mb-8" data-aos="fade-down">
            <a
                href="/"
                class="text-sm font-semibold text-blue-600 hover:text-blue-500 transition"
                >← Kembali ke Beranda</a
            >
            <h1
                class="text-3xl font-extrabold text-slate-900 tracking-tight mt-3"
            >
                Formulir Pesanan Joki Tugas
            </h1>
            <p class="text-slate-500 text-sm mt-1">Isi detail tugas kuliah kamu dengan lengkap agar tim joki kami bisa memberikan hasil pengerjaan terbaik.</p>
        </div>
        <div
            class="bg-white rounded-3xl p-6 sm:p-10 border border-slate-100 shadow-xl shadow-slate-100/50"
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <form
                action="{{ route('orders.store') }}"
                method="POST"
                enctype="multipart/form-data"
                class="space-y-6"
            >
                @csrf
                <div>
                    <label
                        for="category_id"
                        class="block text-sm font-bold text-slate-700"
                        >Kategori / Mata Kuliah</label
                    >
                    <select
                        id="category_id"
                        name="category_id"
                        required
                        class="mt-1 block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm bg-slate-50"
                    >
                        <option value="" disabled selected>
                            -- Pilih Kategori Tugas --
                        </option>
                        @foreach ($categories ?? [] as $category)
                            <option value="{{ $category->id }}">
                                {{ $category->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label
                        for="title"
                        class="block text-sm font-bold text-slate-700"
                        >Judul / Topik Tugas</label
                    >
                    <input
                        type="text"
                        id="title"
                        name="title"
                        required
                        value="{{ old('title') }}"
                        class="mt-1 block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                        placeholder="Contoh: Membuat Aplikasi CRUD Kasir dengan Laravel"
                    />
                </div>

                <div>
                    <label
                        for="price"
                        class="block text-sm font-bold text-slate-700"
                        >Budget Penawaran Kamu (Rp)</label
                    >
                    <p class="text-xs text-slate-400 mb-2">Tentukan harga yang kamu sanggup bayar. Tim joki akan memberikan kualitas hasil kerja menyesuaikan budget ini.</p>
                    <div class="relative mt-1 rounded-xl shadow-sm">
                        <div
                            class="pointer-events-none absolute inset-y-0 left-0 flex items-center pl-4"
                        >
                            <span class="text-slate-400 text-sm font-semibold"
                                >Rp</span
                            >
                        </div>
                        <input
                            type="number"
                            id="price"
                            name="price"
                            required
                            min="10000"
                            value="{{ old('price') }}"
                            class="block w-full pl-12 pr-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                            placeholder="Contoh: 150000"
                        />
                    </div>
                </div>

                <div>
                    <label
                        for="description"
                        class="block text-sm font-bold text-slate-700"
                        >Instruksi Pengerjaan & Detail Tugas</label
                    >
                    <p class="text-xs text-slate-400 mb-2">Tuliskan instruksi dari dosen secara detail, software apa yang wajib dipakai, ketentuan khusus, dll.</p>
                    <textarea
                        id="description"
                        name="description"
                        rows="5"
                        required
                        class="block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm transition-all"
                        placeholder="Tulis instruksi lengkap di sini..."
                        >{{ old('description') }}</textarea
                    >
                </div>

                <div>
                    <label
                        for="deadline"
                        class="block text-sm font-bold text-slate-700"
                        >Batas Waktu Pengumpulan (Deadline)</label
                    >
                    <input
                        type="datetime-local"
                        id="deadline"
                        name="deadline"
                        required
                        class="mt-1 block w-full px-4 py-3 border border-slate-200 rounded-xl focus:outline-none focus:ring-blue-500 focus:border-blue-500 text-sm bg-slate-50"
                    />
                </div>

                <div x-data="{ fileName: '' }">
                    <label class="block text-sm font-bold text-slate-700 mb-1"
                        >File Pendukung / Soal Tugas (Opsional)</label
                    >
                    <div
                        class="mt-1 flex justify-center px-6 pt-5 pb-6 border-2 border-slate-200 border-dashed rounded-2xl bg-slate-50/50 hover:bg-slate-50 transition-colors"
                        :class="fileName
                            ? 'border-blue-400 bg-blue-50/10'
                            : 'border-slate-200'"
                    >
                        <div class="space-y-1 text-center">
                            <span
                                class="text-3xl inline-block mb-2"
                                x-text="fileName ? '✅' : '📁'"
                            ></span>

                            <div
                                class="flex text-sm text-slate-600 justify-center"
                            >
                                <label
                                    for="file_attachment"
                                    class="relative cursor-pointer bg-white rounded-md font-semibold text-blue-600 hover:text-blue-500 focus-within:outline-none"
                                >
                                    <span
                                        x-text="
                                            fileName
                                                ? 'Ganti file'
                                                : 'Pilih file soal'
                                        "
                                    ></span>
                                    <input
                                        id="file_attachment"
                                        name="file_attachment"
                                        type="file"
                                        class="sr-only"
                                        @change="
                                            fileName = $event.target.files[0]
                                                ? $event.target.files[0].name
                                                : ''
                                        "
                                    />
                                </label>
                                <p
                                    class="pl-1"
                                    x-show="!fileName"
                                >atau drag and drop</p>
                            </div>

                            <div
                                x-show="fileName"
                                class="mt-2 text-xs font-semibold text-slate-700 bg-slate-100 px-3 py-1.5 rounded-lg inline-block"
                            >
                                File terpilih:
                                <span
                                    x-text="fileName"
                                    class="text-blue-600 font-mono"
                                ></span>
                            </div>

                            <p class="text-xs text-slate-400">PDF, DOCX, ZIP, RAR, atau Gambar hingga 10MB</p>
                        </div>
                    </div>
                </div>

                <div
                    class="pt-4 border-t border-slate-100 flex justify-end gap-4"
                >
                    <a
                        href="/"
                        class="px-6 py-3 border border-slate-200 rounded-xl text-slate-700 font-semibold text-sm hover:bg-slate-50 transition"
                        >Batal</a
                    >
                    <button
                        type="submit"
                        class="bg-blue-600 text-white px-8 py-3 rounded-xl font-semibold text-sm hover:bg-blue-700 shadow-md shadow-blue-100 transition-all hover:-translate-y-0.5"
                    >
                        Ajukan Pesanan Joki
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection
