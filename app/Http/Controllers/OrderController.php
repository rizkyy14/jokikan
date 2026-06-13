<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    // 1. Halaman List Histori Order
    public function index()
    {
        $orders = Order::with('category')
                        ->where('user_id', Auth::id())
                        ->latest()
                        ->get();

        return view('orders.index', compact('orders'));
    }

    // 2. Halaman Form Create Order
    public function create()
    {
        $categories = Category::all();
        return view('orders.create', compact('categories'));
    }

    // 3. Fungsi Simpan Data (PASTIKAN HANYA ADA SATU FUNGSI INI)
    public function store(Request $request)
    {
        $request->validate([
            'category_id' => ['required', 'exists:categories,id'],
            'title' => ['required', 'string', 'max:255'],
            'description' => ['required', 'string'],
            'deadline' => ['required', 'date', 'after:now'],
            'file_attachment' => ['nullable', 'file', 'mimes:pdf,docx,zip,rar,png,jpg', 'max:10240'],
            'price' => ['required', 'numeric', 'min:10000'], 
        ]);

        $filePath = null;
        if ($request->hasFile('file_attachment')) {
            $filePath = $request->file('file_attachment')->store('attachments', 'public');
        }

        Order::create([
            'user_id' => Auth::id(),
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'file_attachment' => $filePath,
            'deadline' => $request->deadline,
            'price' => $request->price, 
            'status' => 'pending'
        ]);

        return redirect()->route('orders.index')->with('success', 'Pesanan joki berhasil dibuat dengan budget penawaranmu!');
    }

    public function payment()
{
    return $this->hasOne(Payment::class);
}
}