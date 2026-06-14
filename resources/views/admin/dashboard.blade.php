@extends ('layouts.guest')

@section ('content')
    <div
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12"
        x-data="{ adminTab: 'orders' }"
    >
        <div
            class="mb-10 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4"
            data-aos="fade-down"
        >
            <div>
                <h1
                    class="text-3xl font-extrabold text-slate-900 tracking-tight"
                >
                    Pusat Kendali Admin
                </h1>
            </div>
            <span
                class="bg-red-50 text-red-600 text-xs font-bold px-4 py-1.5 rounded-full border border-red-100 uppercase tracking-wider"
            >
                Super Admin Mode
            </span>
        </div>

        <div
            class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-5 gap-4 mb-10"
            data-aos="fade-up"
        >
            <div
                class="bg-white p-5 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/30 flex items-center gap-3"
            >
                <span class="text-2xl p-2.5 bg-blue-50 rounded-xl">📦</span>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Order</p>
                    <h3 class="text-xl font-black text-slate-800">
                        {{ $stats['total_orders'] }}
                    </h3>
                </div>
            </div>
            <div
                class="bg-white p-5 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/30 flex items-center gap-3"
            >
                <span class="text-2xl p-2.5 bg-amber-50 rounded-xl">⏳</span>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Butuh Review</p>
                    <h3 class="text-xl font-black text-slate-800">
                        {{ $stats['pending_orders'] }}
                    </h3>
                </div>
            </div>
            <div
                class="bg-white p-5 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/30 flex items-center gap-3"
            >
                <span class="text-2xl p-2.5 bg-purple-50 rounded-xl">👥</span>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Worker</p>
                    <h3 class="text-xl font-black text-slate-800">
                        {{ $stats['active_workers'] }}
                    </h3>
                </div>
            </div>

            <div
                class="bg-white p-5 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/30 flex items-center gap-3"
            >
                <span class="text-2xl p-2.5 bg-indigo-50 rounded-xl">👨‍🎓</span>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Total Klien/User</p>
                    <h3 class="text-xl font-black text-slate-800">
                        {{ $stats['total_customers'] }}
                    </h3>
                </div>
            </div>
            <div
                class="bg-white p-5 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/30 flex items-center gap-3"
            >
                <span class="text-2xl p-2.5 bg-emerald-50 rounded-xl">💰</span>
                <div>
                    <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">Omset Sukses</p>
                    <h3 class="text-xl font-black text-emerald-600">
                        Rp{{ number_format($stats['total_revenue'], 0, ',', '.') }}
                    </h3>
                </div>
            </div>
        </div>

        <div
            class="flex border-b border-slate-200 gap-6 text-sm font-bold mb-8"
            data-aos="fade-up"
        >
            <button
                @click="adminTab = 'orders'"
                :class="adminTab === 'orders'
                    ? 'text-blue-600 border-b-2 border-blue-600 pb-3'
                    : 'text-slate-400 pb-3'"
            >
                📋 Kontrol Orderan ({{ count($orders) }})
            </button>
            <button
                @click="adminTab = 'workers'"
                :class="adminTab === 'workers'
                    ? 'text-blue-600 border-b-2 border-blue-600 pb-3'
                    : 'text-slate-400 pb-3'"
            >
                👥 Master Tim Worker
            </button>
            <button
                @click="adminTab = 'categories'"
                :class="adminTab === 'categories'
                    ? 'text-blue-600 border-b-2 border-blue-600 pb-3'
                    : 'text-slate-400 pb-3'"
            >
                📚 Master Kategori
            </button>
            <button
                @click="adminTab = 'reviews'"
                :class="adminTab === 'reviews'
                    ? 'text-blue-600 border-b-2 border-blue-600 pb-3'
                    : 'text-slate-400 pb-3'"
            >
                💬 Testimoni Pelanggan ({{ count($reviews) }})
            </button>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 text-emerald-700 rounded-xl text-sm font-medium border border-emerald-100"
            >
                ✓ {{ session('success') }}
            </div>
        @endif

        <div
            x-show="adminTab === 'orders'"
            class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50 overflow-hidden"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider"
                        >
                            <th class="py-4 px-6">Pelanggan</th>
                            <th class="py-4 px-6">Detail Tugas</th>
                            <th class="py-4 px-6">Tawaran Budget</th>
                            <th class="py-4 px-6">Status Sistem</th>
                            <th class="py-4 px-6 text-center">
                                Aksi Otoritas Kendali Admin
                            </th>
                        </tr>
                    </thead>
                    <tbody
                        class="divide-y divide-slate-50 text-sm font-medium text-slate-700"
                    >
                        @foreach ($orders as $item)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-5 px-6">
                                    <span
                                        class="block font-bold text-slate-800"
                                        >{{ $item->user->name }}</span
                                    >
                                    <span
                                        class="text-xs text-slate-400 font-mono"
                                        >{{ $item->user->email }}</span
                                    >
                                </td>
                                <td class="py-5 px-6">
                                    <span
                                        class="bg-slate-100 text-slate-700 text-[10px] font-bold px-2 py-0.5 rounded uppercase"
                                        >{{ $item->category->name }}</span
                                    >
                                    <span
                                        class="block font-bold text-slate-800 mt-1"
                                        >{{ $item->title }}</span
                                    >
                                </td>
                                <td class="py-5 px-6">
                                    <span class="block font-bold text-slate-900"
                                        >Rp {{ number_format($item->price, 0, ',', '.') }}</span
                                    >

                                    <div
                                        class="mt-2 pt-2 border-t border-dashed border-slate-100 text-xs font-medium"
                                    >
                                        @if ($item->payment)
                                            <span
                                                class="block text-[10px] text-slate-400 font-bold uppercase tracking-wider"
                                                >Metode: {{ $item->payment->payment_method }}</span
                                            >
                                            @if ($item->payment->status == 'pending_verification')
                                                <div
                                                    class="mt-1.5 space-y-1.5 p-2 bg-amber-50 rounded-xl border border-amber-100"
                                                >
                                                    <a
                                                        href="{{ asset('storage/' . $item->payment->proof_of_payment) }}"
                                                        target="_blank"
                                                        class="text-blue-600 font-bold hover:underline block text-[11px]"
                                                    >
                                                        👁️ Cek Bukti Transfer
                                                    </a>
                                                    <div class="flex gap-1">
                                                        <form
                                                            action="{{ route('admin.payments.verify', $item->payment->id) }}"
                                                            method="POST"
                                                            class="flex-1"
                                                        >
                                                            @csrf
                                                            @method ('PATCH')
                                                            <input
                                                                type="hidden"
                                                                name="status"
                                                                value="paid"
                                                            />
                                                            <button
                                                                type="submit"
                                                                class="w-full bg-emerald-600 text-white text-[10px] py-1 rounded font-bold hover:bg-emerald-700 transition cursor-pointer text-center"
                                                            >
                                                                Sah (Paid)
                                                            </button>
                                                        </form>
                                                        <form
                                                            action="{{ route('admin.payments.verify', $item->payment->id) }}"
                                                            method="POST"
                                                            class="flex-1"
                                                        >
                                                            @csrf
                                                            @method ('PATCH')
                                                            <input
                                                                type="hidden"
                                                                name="status"
                                                                value="failed"
                                                            />
                                                            <button
                                                                type="submit"
                                                                class="w-full bg-red-600 text-white text-[10px] py-1 rounded font-bold hover:bg-red-700 transition cursor-pointer text-center"
                                                            >
                                                                Tolak
                                                            </button>
                                                        </form>
                                                    </div>
                                                </div>
                                            @else
                                                <span
                                                    class="inline-block text-[9px] font-extrabold px-2 py-0.5 rounded uppercase mt-1
                    {{ $item->payment->status == 'paid' ? 'bg-emerald-50 text-emerald-600 border border-emerald-100' : 'bg-red-50 text-red-600 border border-red-100' }}"
                                                >
                                                    💳 Payment: {{ $item->payment->status }}
                                                </span>
                                            @endif
                                        @else
                                            <span
                                                class="block text-[10px] text-slate-400 italic font-normal mt-1"
                                                >Belum melakukan transfer</span
                                            >
                                        @endif
                                    </div>
                                </td>
                                <td class="py-5 px-6">
                                    <span
                                        class="text-xs font-bold px-3 py-1 rounded-full 
                                    {{ $item->status == 'pending' ? 'bg-amber-50 text-amber-600' : ($item->status == 'approved' ? 'bg-purple-50 text-purple-600' : ($item->status == 'processing' ? 'bg-blue-50 text-blue-600' : ($item->status == 'completing' ? 'bg-emerald-50 text-emerald-600' : 'bg-red-50 text-red-600'))) }}"
                                    >
                                        ● {{ strtoupper($item->status) }}
                                    </span>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex justify-center gap-1.5">
                                        @if ($item->status == 'pending')
                                            <form
                                                action="{{ route('admin.orders.update-status', $item->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method ('PATCH')
                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="approved"
                                                />
                                                <button
                                                    type="submit"
                                                    class="bg-purple-600 text-white text-[11px] px-2.5 py-1.5 rounded-lg font-bold hover:bg-purple-700"
                                                >
                                                    ✓ Setujui Tarif
                                                </button>
                                            </form>
                                            <form
                                                action="{{ route('admin.orders.update-status', $item->id) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method ('PATCH')
                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="rejected"
                                                />
                                                <button
                                                    type="submit"
                                                    class="bg-red-600 text-white text-[11px] px-2.5 py-1.5 rounded-lg font-bold hover:bg-red-700"
                                                >
                                                    ✕ Tolak
                                                </button>
                                            </form>
                                        @elseif ($item->status == 'approved')
                                            <form
                                                action="{{ route('admin.orders.update-status', $item->id) }}"
                                                method="POST"
                                                class="w-full"
                                            >
                                                @csrf
                                                @method ('PATCH')
                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="processing"
                                                />
                                                <button
                                                    type="submit"
                                                    class="bg-blue-600 text-white text-[11px] px-4 py-1.5 rounded-lg font-bold hover:bg-blue-700 w-full"
                                                >
                                                    🛠️ Tugaskan ke Worker (Mulai
                                                    Kerja)
                                                </button>
                                            </form>
                                        @elseif ($item->status == 'processing')
                                            <form
                                                action="{{ route('admin.orders.update-status', $item->id) }}"
                                                method="POST"
                                                class="w-full"
                                            >
                                                @csrf
                                                @method ('PATCH')
                                                <input
                                                    type="hidden"
                                                    name="status"
                                                    value="completing"
                                                />
                                                <button
                                                    type="submit"
                                                    class="bg-emerald-600 text-white text-[11px] px-4 py-1.5 rounded-lg font-bold hover:bg-emerald-700 w-full"
                                                >
                                                    🎉 Selesaikan & Kirim File
                                                    Tugas
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="text-xs text-slate-400 italic"
                                                >Selesai diproses
                                            </span>
                                            <a
                                                href="{{ route('admin.orders.invoice', $item->id) }}"
                                                target="_blank"
                                                class="bg-slate-800 text-white text-[11px] px-2.5 py-1.5 rounded-lg font-bold hover:bg-slate-900 flex items-center gap-1"
                                            >
                                                🖨️ Invoice
                                            </a>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <div
            x-show="adminTab === 'workers'"
            class="grid grid-cols-1 lg:grid-cols-3 gap-8"
        >
            <div
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50 h-fit"
            >
                <h3 class="text-lg font-bold text-slate-900 mb-4">
                    Daftarkan Joki / Worker Baru
                </h3>
                <form
                    action="{{ route('admin.workers.store') }}"
                    method="POST"
                    enctype="multipart/form-data"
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
                            required
                            class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-600 uppercase mb-1"
                            >Email Joki</label
                        >
                        <input
                            type="email"
                            name="email"
                            required
                            class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-600 uppercase mb-1"
                            >Keahlian / Spesialisasi Tugas</label
                        >
                        <input
                            type="text"
                            name="skills"
                            required
                            placeholder="Contoh: Laravel, Mobile Flutter, Python"
                            class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-blue-500 focus:border-blue-500"
                        />
                    </div>
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-600 uppercase mb-1"
                            >Foto Profil Resmi</label
                        >
                        <input
                            type="file"
                            name="profile_photo"
                            required
                            class="w-full text-xs text-slate-500 file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100"
                        />
                    </div>
                    <button
                        type="submit"
                        class="w-full bg-blue-600 text-white font-bold text-sm py-2.5 rounded-xl hover:bg-blue-700 transition"
                    >
                        Simpan & Amankan Data Worker
                    </button>
                </form>

                @if ($errors->any())
                    <div
                        class="p-3 mb-4 bg-red-50 text-red-600 rounded-xl text-xs font-semibold border border-red-100"
                    >
                        <p class="font-bold uppercase mb-1">❌ Gagal Menyimpan:</p>
                        <ul class="list-disc pl-4 space-y-0.5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif
            </div>

            <div
                class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50"
            >
                <h3 class="text-lg font-bold text-slate-900 mb-4">
                    Daftar Joki Aktif
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    @foreach ($workers as $w)
                        <div
                            class="p-4 border border-slate-100 bg-slate-50/50 rounded-2xl flex items-start gap-4 justify-between"
                        >
                            <div class="flex items-center gap-3">
                                @if ($w->profile_photo)
                                    <img
                                        src="{{ asset('storage/' . $w->profile_photo) }}"
                                        class="w-12 h-12 rounded-xl object-cover border border-slate-200 shadow-sm"
                                        alt="Photo"
                                    />
                                @else
                                    <div
                                        class="w-12 h-12 rounded-xl bg-blue-500 flex items-center justify-center text-white font-bold"
                                    >
                                        💻
                                    </div>
                                @endif
                                <div>
                                    <h4
                                        class="font-bold text-slate-800 text-sm leading-tight"
                                    >
                                        {{ $w->name }}
                                    </h4>
                                    <p class="text-xs text-slate-400 font-mono mt-0.5">{{ $w->email }}</p>
                                    <span
                                        class="inline-block bg-blue-50 text-blue-600 font-bold text-[10px] px-2 py-0.5 rounded mt-1.5 uppercase tracking-wide"
                                        >💪 {{ $w->skills }}</span
                                    >
                                </div>
                            </div>
                            <form
                                action="{{ route('admin.workers.destroy', $w->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus worker?');"
                            >
                                @csrf
                                @method ('DELETE')
                                <button
                                    type="submit"
                                    class="text-slate-300 hover:text-red-500 transition text-sm"
                                >
                                    ✕
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div
            x-show="adminTab === 'categories'"
            class="grid grid-cols-1 lg:grid-cols-3 gap-8"
        >
            <div
                class="bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50 h-fit"
            >
                <h3 class="text-lg font-bold text-slate-900 mb-4">
                    Tambah Kategori Baru
                </h3>
                <form
                    action="{{ route('admin.categories.store') }}"
                    method="POST"
                    class="space-y-4"
                >
                    @csrf
                    <div>
                        <label
                            class="block text-xs font-bold text-slate-600 uppercase mb-1"
                            >Nama Kategori Tugas</label
                        >
                        <input
                            type="text"
                            name="name"
                            required
                            placeholder="Contoh: Web Development"
                            class="w-full border border-slate-200 rounded-xl px-3 py-2 text-sm focus:outline-none focus:ring-blue-500"
                        />
                    </div>
                    <button
                        type="submit"
                        class="w-full bg-blue-600 text-white font-bold text-sm py-2.5 rounded-xl hover:bg-blue-700 transition"
                    >
                        Buat Kategori
                    </button>
                </form>
            </div>

            <div
                class="lg:col-span-2 bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50"
            >
                <h3 class="text-lg font-bold text-slate-900 mb-4">
                    Kategori Tersedia
                </h3>
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                    @foreach ($categories as $c)
                        <div
                            class="p-4 border border-slate-100 rounded-2xl flex justify-between items-center bg-slate-50/50"
                        >
                            <div>
                                <h4 class="font-bold text-slate-800 text-sm">
                                    📚 {{ $c->name }}
                                </h4>
                                <p class="text-[10px] text-slate-400 font-mono mt-0.5">Slug: {{ $c->slug }}</p>
                            </div>
                            <form
                                action="{{ route('admin.categories.destroy', $c->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus kategori?');"
                            >
                                @csrf
                                @method ('DELETE')
                                <button
                                    type="submit"
                                    class="text-slate-300 hover:text-red-500 transition text-xs font-bold"
                                >
                                    ✕
                                </button>
                            </form>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <div
            x-show="adminTab === 'reviews'"
            class="bg-white p-6 rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50"
        >
            <h3 class="text-lg font-bold text-slate-900 mb-2">
                Ulasan & Testimoni Layanan
            </h3>
            <p class="text-xs text-slate-400 mb-6">Umpan balik langsung dari customer terkait performa hasil pengerjaan joki.</p>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                @forelse ($reviews as $rev)
                    <div
                        class="p-4 border border-slate-100 bg-slate-50/50 rounded-2xl flex flex-col justify-between"
                    >
                        <div>
                            <div class="flex justify-between items-start mb-2">
                                <div>
                                    <h4
                                        class="font-bold text-slate-800 text-sm leading-tight"
                                    >
                                        {{ $rev->user->name }}
                                    </h4>
                                    <span
                                        class="text-[10px] font-mono text-slate-400"
                                        >Order #JKN-{{ $rev->order_id }}</span
                                    >
                                </div>
                                <span
                                    class="text-xs font-bold text-amber-500 bg-amber-50 px-2 py-0.5 rounded-lg border border-amber-100"
                                >
                                    ⭐ {{ $rev->rating }}/5
                                </span>
                            </div>
                            <p class="text-xs text-slate-600 italic bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm">"{{ $rev->comment }}"</p>
                        </div>

                        <div
                            class="mt-4 pt-2 border-t border-slate-100 flex justify-between items-center text-[10px] text-slate-400"
                        >
                            <span
                                >Tgl: {{ $rev->created_at->format('d/m/Y') }}</span
                            >
                            <form
                                action="{{ route('admin.reviews.destroy', $rev->id) }}"
                                method="POST"
                                onsubmit="return confirm('Hapus ulasan ini?');"
                            >
                                @csrf
                                @method ('DELETE')
                                <button
                                    type="submit"
                                    class="text-red-500 font-bold hover:underline cursor-pointer"
                                >
                                    Hapus Ulasan
                                </button>
                            </form>
                        </div>
                    </div>
                @empty
                    <div
                        class="col-span-3 text-center py-8 text-slate-400 text-sm italic"
                    >
                        Belum ada customer yang memberikan ulasan.
                    </div>
                @endforelse
            </div>
        </div>
    </div>
@endsection
