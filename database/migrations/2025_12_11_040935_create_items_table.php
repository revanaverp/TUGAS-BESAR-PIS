<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
public function up()
{
    Schema::create('items', function (Blueprint $table) {
        $table->id();
        // Kolom untuk menyimpan ID user yang memposting (Relasi)
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); 
        
        $table->string('title');        // Judul barang (misal: Kunci Motor Honda)
        $table->text('description');    // Deskripsi lengkap
        $table->enum('type', ['lost', 'found']); // Pilihan: Kehilangan / Menemukan
        $table->date('date_event');     // Tanggal kejadian
        $table->string('location');     // Lokasi kejadian
        $table->string('contact_info'); // Kontak (WA/Line)
        $table->string('image_path')->nullable(); // Foto barang (boleh kosong)
        $table->enum('status', ['active', 'resolved'])->default('active'); // Status laporan
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('items');
    }
};
