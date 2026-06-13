<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $blueprint) {
            // Kita definisikan ulang kolom status dengan menambahkan 'rejected' di dalamnya
            $blueprint->enum('status', ['pending', 'approved', 'processing', 'completing', 'rejected'])
                      ->default('pending')
                      ->change(); // <-- Method .change() ini yang merubah struktur di MySQL
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $blueprint) {
            // Jika di-rollback, kembalikan ke ENUM versi awal
            $blueprint->enum('status', ['pending', 'approved', 'processing', 'completing'])
                      ->default('pending')
                      ->change();
        });
    }
};