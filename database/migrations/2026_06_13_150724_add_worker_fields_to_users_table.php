<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->string('skills')->nullable()->after('email'); // Menyimpan keahlian (contoh: Laravel, Flutter)
        $table->string('profile_photo')->nullable()->after('skills'); // Menyimpan path foto joki
    });
}

public function down(): void
{
    Schema::table('users', function (Blueprint $table) {
        $table->dropColumn(['skills', 'profile_photo']);
    });
}
};
