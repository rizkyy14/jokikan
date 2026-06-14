<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Review;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
{
    $testimonials = Review::with('user')
                        ->where('rating', '>=', 4)
                        ->latest()
                        ->take(6)
                        ->get();

    $workers = User::where('role_id', 2)
                    ->latest()
                    ->take(4)
                    ->get();

    return view('landing', compact('testimonials', 'workers'));
}
}