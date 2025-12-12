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
        Schema::table('items', function (Blueprint $table) {
            // Menambahkan kolom 'category' setelah kolom 'title'
            // Kita beri default 'Lain-lain' agar data lama tidak error
            $table->string('category')->after('title')->default('Lain-lain');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('items', function (Blueprint $table) {
            // Menghapus kolom jika migrasi dibatalkan (rollback)
            $table->dropColumn('category');
        });
    }
};