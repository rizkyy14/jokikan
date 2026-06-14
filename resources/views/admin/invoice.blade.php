<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <title>Invoice #JKN-{{ $order->id }}</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white;
                color: black;
            }
        }
    </style>
</head>
<body class="bg-slate-50 py-10 px-4">
    <div
        class="max-w-3xl mx-auto bg-white p-8 rounded-2xl border border-slate-200 shadow-sm"
    >
        <div
            class="no-print flex justify-between items-center mb-8 bg-slate-100 p-4 rounded-xl"
        >
            <a
                href="{{ route('admin.dashboard') }}"
                class="text-sm font-bold text-slate-600 hover:underline"
                >← Kembali ke Dashboard</a
            >
            <button
                onclick="window.print()"
                class="bg-blue-600 text-white text-xs font-bold px-4 py-2 rounded-lg hover:bg-blue-700 transition cursor-pointer"
            >
                🖨️ Cetak / Simpan PDF
            </button>
        </div>
        <div
            class="flex justify-between items-start border-b border-slate-200 pb-6 mb-6"
        >
            <div>
                <h1 class="text-3xl font-black text-blue-600 tracking-tight">
                    JOKIKAN.
                </h1>
                <p class="text-xs text-slate-400 mt-1">Solusi Tugas Koding & Mobile Aplikasi Profesional</p>
            </div>
            <div class="text-right">
                <h2 class="text-xl font-bold text-slate-800">INVOICE RESMI</h2>
                <p class="text-xs font-mono text-slate-400 mt-0.5">ID: #JKN-{{ $order->id }}</p>
                <p class="text-xs text-slate-500 mt-1">Tanggal: {{ $order->created_at->format('d M Y') }}</p>
            </div>
        </div>
        <div class="grid grid-cols-2 gap-6 mb-8 text-sm">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Diterbitkan Oleh:</p>
                <p class="font-bold text-slate-800">Management Jokikan Center</p>
                <p class="text-xs text-slate-500">Medan, Indonesia</p>
            </div>
            <div class="text-right">
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider mb-1">Ditujukan Kepada:</p>
                <p class="font-bold text-slate-800">{{ $order->user->name }}</p>
                <p class="text-xs text-slate-500 font-mono">{{ $order->user->email }}</p>
            </div>
        </div>
        <table class="w-full text-left text-sm mb-6 border-collapse">
            <thead>
                <tr
                    class="bg-slate-50 text-slate-500 font-bold border-b border-slate-200"
                >
                    <th class="py-3 px-4">Deskripsi Layanan Jokian</th>
                    <th class="py-3 px-4">Kategori</th>
                    <th class="py-3 px-4 text-right">Total Tarif</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-slate-100 text-slate-700">
                <tr>
                    <td class="py-4 px-4 font-bold text-slate-800">
                        {{ $order->title }}
                    </td>
                    <td class="py-4 px-4">
                        <span
                            class="bg-slate-100 text-slate-600 text-xs px-2 py-0.5 rounded uppercase font-bold"
                            >{{ $order->category->name }}</span
                        >
                    </td>
                    <td class="py-4 px-4 text-right font-bold text-slate-900">
                        Rp {{ number_format($order->price, 0, ',', '.') }}
                    </td>
                </tr>
            </tbody>
        </table>

        <div class="border-t border-slate-200 pt-4 flex flex-col items-end">
            <div class="w-64 space-y-2 text-sm">
                <div
                    class="flex justify-between font-bold text-slate-800 text-base border-t border-slate-200 pt-2"
                >
                    <span>Total Bayar:</span>
                    <span class="text-blue-600"
                        >Rp {{ number_format($order->price, 0, ',', '.') }}</span
                    >
                </div>
                <div class="flex justify-between text-xs font-semibold mt-2">
                    <span>Status Transaksi:</span>
                    <span
                        class="uppercase tracking-wider px-2 py-0.5 rounded {{ $order->status == 'completing' ? 'bg-emerald-50 text-emerald-600' : 'bg-amber-50 text-amber-600' }}"
                    >
                        ● {{ $order->status }}
                    </span>
                </div>
            </div>
        </div>

        <div
            class="text-center text-xs text-slate-400 border-t border-slate-100 pt-8 mt-12"
        >
            Terima kasih telah mempercayakan pengerjaan proyek kodingmu di
            Jokikan.<br />
            <span class="font-semibold text-slate-500"
                >Layanan ini sah dikontrol penuh oleh Super Admin.</span
            >
        </div>
    </div>
</body>
</html>
