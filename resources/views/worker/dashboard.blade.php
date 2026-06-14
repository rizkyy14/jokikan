<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Worker Dashboard - Jokikan</title>
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
</head>
<body class="bg-slate-50 text-slate-800 font-sans">
    <header
        class="bg-white border-b border-slate-200 py-4 px-6 flex justify-between items-center sticky top-0 z-50"
    >
        <div>
            <h1 class="text-xl font-black text-blue-600 tracking-tight">
                JOKIKAN
                <span
                    class="text-xs bg-blue-100 text-blue-700 font-bold px-2 py-0.5 rounded-md uppercase ml-1"
                    >Worker Panel</span
                >
            </h1>
        </div>
        <div class="flex items-center gap-4">
            <div class="text-right">
                <p class="text-sm font-bold text-slate-900">{{ $worker->name }}</p>
                <p class="text-[11px] text-slate-400 font-medium">Keahlian: <span class="text-blue-600 font-bold">{{ $worker->skills }}</span></p>
            </div>
            <form action="/logout" method="POST">
                @csrf
                <button
                    type="submit"
                    class="bg-red-50 text-red-600 text-xs font-bold px-3 py-1.5 rounded-xl hover:bg-red-100 transition cursor-pointer"
                >
                    Logout
                </button>
            </form>
        </div>
    </header>

    <main class="max-w-7xl mx-auto py-10 px-4 sm:px-6 lg:px-8">
        @if (session('success'))
            <div
                class="mb-6 p-4 bg-emerald-50 border border-emerald-100 text-emerald-600 rounded-2xl text-sm font-semibold"
            >
                {{ session('success') }}
            </div>
        @endif

        <div
            class="bg-slate-900 p-8 rounded-3xl text-white mb-10 shadow-xl shadow-slate-900/10 flex flex-col md:flex-row justify-between items-start md:items-center gap-4"
        >
            <div>
                <h2 class="text-2xl font-black">
                    Halo, {{ $worker->name }}! 👋
                </h2>
            </div>
            <div
                class="bg-slate-800 border border-slate-700 p-3 rounded-2xl text-center min-w-[120px]"
            >
                <span
                    class="block text-2xl font-black text-blue-400"
                    >{{ count($myTasks) }}</span
                >
                <span
                    class="text-[10px] uppercase font-bold text-slate-500 tracking-wider"
                    >Tugas Relevan</span
                >
            </div>
        </div>

        <div
            class="bg-white rounded-3xl border border-slate-100 shadow-xl shadow-slate-100/40 overflow-hidden"
        >
            <div class="px-6 py-5 border-b border-slate-100 bg-slate-50/50">
                <h3 class="font-bold text-slate-900 text-base">
                    📋 Antrean Project
                </h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse text-sm">
                    <thead>
                        <tr
                            class="border-b border-slate-200 text-slate-400 font-bold text-xs uppercase tracking-wider bg-slate-50/50"
                        >
                            <th class="py-4 px-6">ID / Judul Tugas</th>
                            <th class="py-4 px-6">Kategori</th>
                            <th class="py-4 px-6">Deadline</th>
                            <th class="py-4 px-6">Status Progres</th>
                            <th class="py-4 px-6 text-center">Aksi Operasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100 text-slate-700">
                        @forelse ($myTasks as $task)
                            <tr class="hover:bg-slate-50/60 transition">
                                <td class="py-5 px-6">
                                    <span
                                        class="block text-[10px] font-mono text-slate-400"
                                        >#JKN-{{ $task->id }}</span
                                    >
                                    <span
                                        class="font-bold text-slate-900 text-sm block mt-0.5"
                                        >{{ $task->title }}</span
                                    >
                                    <p class="text-xs text-slate-400 mt-1 max-w-xs truncate">{{ $task->description }}</p>
                                </td>
                                <td class="py-5 px-6">
                                    <span
                                        class="bg-blue-50 text-blue-600 font-extrabold text-[10px] px-2.5 py-1 rounded-lg uppercase border border-blue-100"
                                    >
                                        {{ $task->category->name }}
                                    </span>
                                </td>
                                <td
                                    class="py-5 px-6 text-xs font-medium text-slate-600"
                                >
                                    📅 {{ \Carbon\Carbon::parse($task->deadline)->format('d M Y') }}
                                </td>
                                <td class="py-5 px-6">
                                    <span
                                        class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-bold
                                        {{ $task->status == 'processing' ? 'bg-blue-50 text-blue-600 border border-blue-100' : 'bg-emerald-50 text-emerald-600 border border-emerald-100' }}"
                                    >
                                        ● {{ $task->status }}
                                    </span>
                                </td>
                                <td class="py-5 px-6">
                                    <div class="flex justify-center">
                                        @if ($task->status == 'processing')
                                            <form
                                                action="{{ route('worker.tasks.update', $task->id) }}"
                                                method="POST"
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
                                                    class="bg-slate-900 text-white font-bold text-xs px-4 py-2 rounded-xl hover:bg-slate-800 transition cursor-pointer shadow-md"
                                                >
                                                    🚀 Set Selesai Koding
                                                </button>
                                            </form>
                                        @else
                                            <span
                                                class="text-xs text-slate-400 italic"
                                                >Tugas Selesai Ditangani</span
                                            >
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td
                                    colspan="5"
                                    class="text-center py-12 text-slate-400 text-sm italic"
                                >
                                    Belum ada tugas proyek masuk yang cocok
                                    dengan keahlian ({{ $worker->skills }}) kamu
                                    saat ini.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </main>
</body>
</html>
