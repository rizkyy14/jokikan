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
        $workerSkills = strtolower($worker->skills);

        $myTasks = Order::with(['user', 'category'])
            ->where(function($query) use ($workerSkills) {
                $query->whereHas('category', function($q) use ($workerSkills) {
                    $q->whereRaw("LOWER(name) LIKE ?", ["%{$workerSkills}%"]);
                })
                ->orWhereRaw("LOWER(title) LIKE ?", ["%{$workerSkills}%"]);
            })
            ->latest()
            ->get();

        return view('worker.dashboard', compact('worker', 'myTasks'));
    }

    public function updateTaskStatus(Request $request, $id)
    {
        $task = Order::findOrFail($id);
        $task->update([
            'status' => $request->status
        ]);

        return back()->with('success', 'Status progres tugas berhasil diperbarui!');
    }
}

