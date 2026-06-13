<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkerController extends Controller
{
    public function index()
    {
        $worker = Auth::user();

        // Mengambil keahlian worker (misal teksnya: "Laravel, Tailwind, Flutter")
        $workerSkills = strtolower($worker->skills);

        // Ambil semua orderan/tasks yang statusnya 'processing' (siap dikerjakan)
        // atau 'approved' (sudah dibayar) yang cocok dengan kategori keahlian
        $myTasks = Order::with(['user', 'category'])
            ->where(function($query) use ($workerSkills) {
                // Cari berdasarkan nama kategori yang mirip dengan skill worker
                $query->whereHas('category', function($q) use ($workerSkills) {
                    $q->whereRaw("LOWER(name) LIKE ?", ["%{$workerSkills}%"]);
                })
                // Atau cari jika judul/deskripsi tugas mengandung kata kunci dari skill worker
                ->orWhereRaw("LOWER(title) LIKE ?", ["%{$workerSkills}%"]);
            })
            ->latest()
            ->get();

        return view('worker.dashboard', compact('worker', 'myTasks'));
    }

    // Fungsi Opsional jika worker ingin mengubah status pengerjaan tugasnya
    public function updateTaskStatus(Request $request, $id)
    {
        $task = Order::findOrFail($id);
        $task->update([
            'status' => $request->status // misal diubah ke 'completing' oleh worker jika kodingan beres
        ]);

        return back()->with('success', 'Status progres tugas berhasil diperbarui!');
    }
}