<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Review; // <-- WAJIB TAMBAHKAN INI UNTUK MEMANGGIL DATA ULASAN

class DashboardController extends Controller
{
    public function index()
    {
        // Ambil maksimal 6 ulasan terbaik (rating 4 dan 5) beserta data user yang mengulas
        $testimonials = Review::with('user')
                            ->where('rating', '>=', 4)
                            ->latest()
                            ->take(6)
                            ->get();

        // Pengguna dialihkan ke landing page dengan membawa data testimoni
        return view('landing', compact('testimonials'));
    }
}