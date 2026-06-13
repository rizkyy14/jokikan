<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    // Daftarkan semua kolom database agar diizinkan masuk lewat Order::create()
    protected $fillable = [
        'user_id',        // <-- Pastikan ini sudah tertulis dengan benar
        'category_id',
        'title',
        'description',
        'file_attachment',
        'deadline',
        'price',
        'status',
    ];

    /**
     * Relasi ke model User (Pemilik pesanan)
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Relasi ke model Category (Jenis tugas)
     */
    public function category()
    {
        return $this->belongsTo(Category::class);
    }

    public function payment()
    {
        return $this->hasOne(Payment::class);
    }
    
    public function review()
{
    return $this->hasOne(Review::class);
}
}