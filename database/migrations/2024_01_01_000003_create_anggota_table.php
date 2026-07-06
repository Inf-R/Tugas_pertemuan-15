<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('anggota', function (Blueprint $table) {
            $table->id();
            
            // Disesuaikan dengan StoreAnggotaRequest
            $table->string('kode_anggota', 20)->unique();
            $table->string('nama', 100);
            $table->string('email', 100)->unique();
            $table->string('telepon', 15);
            $table->text('alamat');
            $table->date('tanggal_lahir');
            
            // Disesuaikan dengan opsi di validasi form
            $table->enum('jenis_kelamin', ['Laki-laki', 'Perempuan']);
            
            // Pekerjaan boleh kosong (nullable) sesuai validasi
            $table->string('pekerjaan', 50)->nullable(); 
            $table->date('tanggal_daftar');
            
            // Tetap dipertahankan karena ada di model Accessor/Scope kamu
            $table->integer('umur')->default(20); 
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif');
            
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('anggota');
    }
};