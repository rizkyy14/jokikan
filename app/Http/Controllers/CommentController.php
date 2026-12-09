<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CommentController extends Controller
{
    public function store(Request $request)
{
    $request->validate(['body' => 'required|string|max:500']);

    Comment::create([
        'user_id' => auth()->id(),
        'order_id' => $request->order_id, // Opsional
        'body' => $request->body,
    ]);

    return back()->with('success', 'Komentar berhasil dikirim.');
}
}
