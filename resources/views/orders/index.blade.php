@extends ('layouts.guest')

@section ('content')
    <div class="max-w-6xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
        <div
            class="flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4 mb-8"
            data-aos="fade-down"
        >
            <div>
                <h1
                    class="text-3xl font-extrabold text-slate-900 tracking-tight"
                >
                    Histori Joki Kamu
                </h1>
                <p class="text-slate-500 text-sm mt-1">Pantau status pengerjaan tugas dan penawaran harga kamu di sini secara real-time.</p>
            </div>
            <a
                href="/orders/create"
                class="bg-blue-600 text-white px-5 py-2.5 rounded-xl font-semibold text-sm hover:bg-blue-700 shadow-md shadow-blue-100 transition-all hover:-translate-y-0.5"
            >
                + Pesan Joki Baru
            </a>
        </div>

        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 border-l-4 border-emerald-500 text-emerald-700 rounded-xl text-sm font-medium shadow-sm"
                data-aos="fade-right"
            >
                🎉 {{ session('success') }}
            </div>
        @endif

        <div
            class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/50 overflow-hidden"
            data-aos="fade-up"
            data-aos-delay="100"
        >
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr
                            class="bg-slate-50/70 border-b border-slate-100 text-slate-400 text-xs font-bold uppercase tracking-wider"
                        >
                            <th class="py-4 px-6">Tugas / Judul</th>
                            <th class="py-4 px-6">Kategori</th>
                            <th class="py-4 px-6">Deadline</th>
                            <th class="py-4 px-6">Penawaran Budget</th>
                            <th class="py-4 px-6">Status Pengerjaan</th>
                        </tr>
                    </thead>
                    <tbody
                        class="divide-y divide-slate-50 text-sm font-medium text-slate-700"
                    >
                        @forelse ($orders as $order)
                            <tr class="hover:bg-slate-50/50 transition-colors">
                                <td class="py-5 px-6">
                                    <span
                                        class="block font-bold text-slate-800 text-base"
                                        >{{ $order->title }}</span
                                    >
                                    @if ($order->file_attachment)
                                        <a
                                            href="{{ asset('storage/' . $order->file_attachment) }}"
                                            target="_blank"
                                            class="inline-flex items-center text-xs text-blue-600 hover:underline mt-1 font-semibold"
                                        >
                                            📎 Lihat File Lampiran
                                        </a>
                                    @else
                                        <span
                                            class="text-xs text-slate-400 mt-1 block"
                                            >Tidak ada lampiran file</span
                                        >
                                    @endif
                                </td>
                                <td class="py-5 px-6">
                                    <span
                                        class="bg-slate-100 text-slate-700 px-3 py-1 rounded-lg text-xs font-bold"
                                    >
                                        {{ $order->category->name }}
                                    </span>
                                </td>
                                <td
                                    class="py-5 px-6 text-slate-500 font-mono text-xs"
                                >
                                    {{ date('d M Y - H:i', strtotime($order->deadline)) }}
                                </td>
                                <td class="py-5 px-6 font-bold text-slate-900">
                                    Rp {{ number_format($order->price, 0, ',', '.') }}
                                </td>
                                <td class="py-5 px-6">
                                    @if ($order->status == 'pending')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-600 border border-amber-100"
                                            >⏳ Menunggu Review Tarif</span
                                        >

                                    @elseif ($order->status == 'approved')
                                        <div
                                            class="bg-purple-50 p-4 rounded-2xl border border-purple-100 max-w-xs shadow-sm"
                                        >
                                            <span
                                                class="block text-xs font-black text-purple-700 uppercase mb-2"
                                                >💸 Selesaikan Pembayaran</span
                                            >

                                            @if ($order->payment && $order->payment->status == 'pending_verification')
                                                <span
                                                    class="inline-block text-[11px] bg-amber-500 text-white px-2 py-1 rounded-lg font-bold shadow-sm animate-pulse"
                                                    >⏳ Menunggu Verifikasi
                                                    Admin</span
                                                >
                                            @else
                                                <form
                                                    action="{{ route('orders.payment.submit', $order->id) }}"
                                                    method="POST"
                                                    enctype="multipart/form-data"
                                                    class="space-y-2"
                                                >
                                                    @csrf
                                                    <label
                                                        class="block text-[10px] font-bold text-slate-500 uppercase"
                                                        >Pilih Metode:</label
                                                    >
                                                    <select
                                                        name="payment_method"
                                                        required
                                                        class="w-full text-xs border bg-white rounded-lg p-2 focus:outline-none focus:ring-1 focus:ring-purple-500"
                                                    >
                                                        <option
                                                            value="Transfer Bank Mandiri"
                                                        >
                                                            Mandiri — 111000222
                                                            (a.n Rizky)
                                                        </option>
                                                        <option
                                                            value="E-Wallet DANA"
                                                        >
                                                            DANA — 0812345678
                                                            (a.n Rizky)
                                                        </option>
                                                    </select>

                                                    <label
                                                        class="block text-[10px] font-bold text-slate-500 uppercase mt-1"
                                                        >Upload Gambar
                                                        Bukti:</label
                                                    >
                                                    <input
                                                        type="file"
                                                        name="proof_of_payment"
                                                        required
                                                        class="w-full text-xs text-slate-500 file:mr-3 file:py-1 file:px-2 file:rounded file:border-0 file:text-xs file:font-bold file:bg-purple-100 file:text-purple-700 hover:file:bg-purple-200"
                                                    />

                                                    <button
                                                        type="submit"
                                                        class="w-full bg-purple-600 text-white text-xs font-bold py-2 rounded-xl hover:bg-purple-700 transition shadow-md shadow-purple-600/10 mt-2"
                                                    >
                                                        Kirim Bukti Transfer
                                                    </button>
                                                </form>
                                            @endif
                                        </div>

                                    @elseif ($order->status == 'processing')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-600 border border-blue-100"
                                            >🛠️ Sedang Dikerjakan Worker</span
                                        >
                                    @elseif ($order->status == 'completing')
                                        <div class="space-y-2">
                                            <span
                                                class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-600 border border-emerald-100"
                                            >
                                                ✅ Selesai Dikerjakan
                                            </span>

                                            <div
                                                class="bg-slate-50 p-3 rounded-xl border border-slate-200/60 max-w-xs text-left"
                                            >
                                                @if ($order->review)
                                                    <p class="text-[11px] font-bold text-amber-500">⭐ Rating: {{ $order->review->rating }}/5</p>
                                                    <p class="text-xs italic text-slate-500 mt-0.5">"{{ $order->review->comment }}"</p>
                                                @else
                                                    <form
                                                        action="{{ route('orders.review.submit', $order->id) }}"
                                                        method="POST"
                                                        class="space-y-1.5"
                                                    >
                                                        @csrf
                                                        <label
                                                            class="block text-[10px] font-bold text-slate-400 uppercase"
                                                            >Berikan
                                                            Penilaian:</label
                                                        >
                                                        <select
                                                            name="rating"
                                                            required
                                                            class="w-full text-xs bg-white border rounded p-1 focus:outline-none"
                                                        >
                                                            <option value="5">
                                                                ⭐⭐⭐⭐⭐
                                                                (Sangat Puas)
                                                            </option>
                                                            <option value="4">
                                                                ⭐⭐⭐⭐ (Puas)
                                                            </option>
                                                            <option value="3">
                                                                ⭐⭐⭐ (Cukup)
                                                            </option>
                                                            <option value="2">
                                                                ⭐⭐ (Kurang
                                                                Puas)
                                                            </option>
                                                            <option value="1">
                                                                ⭐ (Buruk)
                                                            </option>
                                                        </select>
                                                        <textarea
                                                            name="comment"
                                                            required
                                                            placeholder="Tulis testimoni kodingannya..."
                                                            rows="2"
                                                            class="w-full text-xs bg-white border rounded p-1.5 focus:outline-none"
                                                        ></textarea>
                                                        <button
                                                            type="submit"
                                                            class="w-full bg-slate-800 text-white text-[10px] font-bold py-1 rounded-lg hover:bg-slate-900 transition"
                                                        >
                                                            Kirim Testimoni
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    @elseif ($order->status == 'rejected')
                                        <span
                                            class="inline-flex items-center px-3 py-1 rounded-full text-xs font-bold bg-red-50 text-red-600 border border-red-100"
                                            >❌ Pesanan Ditolak</span
                                        >
                                    @endif
                                </td>
                                ss
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="py-16 text-center">
                                    <span class="text-4xl block mb-3">🛒</span>
                                    <h3
                                        class="text-slate-800 font-bold text-base"
                                    >
                                        Belum Ada Histori Pesanan
                                    </h3>
                                    <p class="text-slate-400 text-xs mt-1">Kamu belum pernah mengajukan tugas ke sistem Jokikan.</p>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
