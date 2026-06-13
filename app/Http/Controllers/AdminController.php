<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\User;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Hash;

class AdminController extends Controller
{
    public function index()
    {
        if (Auth::user()->role_id != 1) { abort(403); }

        $stats = [
            'total_orders'    => Order::count(),
            'pending_orders'  => Order::where('status', 'pending')->count(),
            'active_workers'  => User::where('role_id', 2)->count(),
            'total_customers' => User::where('role_id', 3)->count(), // Hitung jumlah client yang mendaftar
            'total_revenue'   => Order::where('status', 'completing')->sum('price'),
        ];

        $orders = Order::with(['user', 'category', 'payment'])->latest()->get();
        $categories = Category::all();
        $workers = User::where('role_id', 2)->latest()->get();
        $reviews = \App\Models\Review::with(['user', 'order'])->latest()->get(); // <-- TAMBAHKAN BARIS INI

        return view('admin.dashboard', compact('stats', 'orders', 'categories', 'workers', 'reviews')); // <-- TAMBAHKAN $reviews DI COMPACT
    }

    // 1. KENDALI 5 STATUS ORDERAN OLEH ADMIN
    public function updateStatus(Request $request, $id)
    {
        if (Auth::user()->role_id != 1) { abort(403); }

        $request->validate([
            'status' => ['required', 'in:approved,processing,completing,rejected']
        ]);

        $order = Order::findOrFail($id);
        $order->update(['status' => $request->status]);

        return back()->with('success', 'Status pesanan #' . $id . ' berhasil diubah menjadi ' . $request->status);
    }

    // 2. CRUD: SIMPAN KATEGORI BARU
    public function storeCategory(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255', 'unique:categories,name'],
        ]);

        Category::create([
            'name' => $request->name,
            'slug' => \Str::slug($request->name)
        ]);

        return back()->with('success', 'Kategori baru berhasil ditambahkan!');
    }

    // CRUD: HAPUS KATEGORI
    public function destroyCategory($id)
    {
        Category::findOrFail($id)->delete();
        return back()->with('success', 'Kategori berhasil dihapus dari sistem.');
    }

    // 3. CRUD: TAMBAH WORKER / JOKI BARU
    public function storeWorker(Request $request)
{
    $request->validate([
        'name' => ['required', 'string', 'max:255'],
        'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
        'skills' => ['required', 'string'],
        
        // KITA NAIKKAN BATAS MAKSIMALNYA MENJADI 20MB (20480 KB)
        'profile_photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png', 'max:20480'], 
    ]);

    // ... sisa kode di bawahnya tetap sama ...
    $photoPath = null;
    if ($request->hasFile('profile_photo')) {
        $photoPath = $request->file('profile_photo')->store('workers', 'public');
    }

    $worker = new \App\Models\User();
    $worker->name = $request->name;
    $worker->email = $request->email;
    $worker->password = \Illuminate\Support\Facades\Hash::make('password123');
    $worker->role_id = 2; 
    $worker->skills = $request->skills;
    $worker->profile_photo = $photoPath;
    $worker->save();

    return back()->with('success', 'Worker ' . $request->name . ' berhasil didaftarkan!');
}

    // CRUD: HAPUS WORKER
    public function destroyWorker($id)
    {
        $worker = User::findOrFail($id);
        if ($worker->profile_photo) {
            Storage::disk('public')->delete($worker->profile_photo);
        }
        $worker->delete();
        return back()->with('success', 'Data worker berhasil dihapus.');
    }

    public function printInvoice($id)
{
    // Pastikan cuma admin yang bisa akses
    if (Auth::user()->role_id != 1) { abort(403); }

    $order = Order::with(['user', 'category'])->findOrFail($id);

    return view('admin.invoice', compact('order'));
}

public function submitPayment(Request $request, $id)
{
    $request->validate([
        'payment_method' => ['required', 'string'],
        'proof_of_payment' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:5120'], // Max 5MB
    ]);

    $path = $request->file('proof_of_payment')->store('payments', 'public');

    // Buat atau perbarui record payment
    \App\Models\Payment::updateOrCreate(
        ['order_id' => $id],
        [
            'payment_method' => $request->payment_method,
            'proof_of_payment' => $path,
            'status' => 'pending_verification' // Sesuai ENUM di gambarmu
        ]
    );

    return back()->with('success', 'Bukti pembayaran berhasil diunggah! Menunggu verifikasi admin.');
}

public function verifyPayment(Request $request, $id)
{
    if (Auth::user()->role_id != 1) { abort(403); }

    $request->validate([
        'status' => ['required', 'in:paid,failed']
    ]);

    $payment = \App\Models\Payment::findOrFail($id);
    $payment->update(['status' => $request->status]);

    // Opsi Tambahan: Jika pembayaran SAH ('paid'), otomatis ubah status orderan dari 'approved' ke 'processing' (mulai dikerjakan)
    if ($request->status == 'paid') {
        $payment->order->update(['status' => 'processing']);
    }

    return back()->with('success', 'Status verifikasi pembayaran berhasil diperbarui!');
}

// 1. KLIEN MENGIRIM ULASAN
public function storeReview(Request $request, $id)
{
    $request->validate([
        'rating' => ['required', 'integer', 'min:1', 'max:5'],
        'comment' => ['required', 'string', 'max:500'],
    ]);

    \App\Models\Review::create([
        'order_id' => $id,
        'user_id' => Auth::id(),
        'rating' => $request->rating,
        'comment' => $request->comment,
    ]);

    return back()->with('success', 'Terima kasih atas ulasan dan testimoninya!');
}

// 2. ADMIN MENGHAPUS ULASAN
public function destroyReview($id)
{
    if (Auth::user()->role_id != 1) { abort(403); }

    \App\Models\Review::findOrFail($id)->delete();
    return back()->with('success', 'Ulasan buruk berhasil dihapus dari sistem.');
}
}