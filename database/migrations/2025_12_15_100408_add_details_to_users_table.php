<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('fakultas')->nullable()->after('email');
            $table->string('prodi')->nullable()->after('fakultas');
            $table->string('no_wa')->nullable()->after('prodi');
            $table->string('tempat_lahir')->nullable()->after('no_wa');
            $table->date('tanggal_lahir')->nullable()->after('tempat_lahir');
            $table->text('alamat')->nullable()->after('tanggal_lahir');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['fakultas', 'prodi', 'no_wa', 'tempat_lahir', 'tanggal_lahir', 'alamat']);
        });
    }
};