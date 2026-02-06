<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('pengaduan', function (Blueprint $table) {
            $table->id('id_pengaduan');

            // ID yang dibagikan ke penghuni
            $table->string('kode_pengaduan', 30)->unique();

            $table->string('nama_penghuni', 100);
            $table->string('no_hp', 20);

            $table->string('tower', 10);
            $table->string('lantai', 10);
            $table->string('unit', 30)->nullable();

            $table->string('lokasi_keluhan', 255);
            $table->text('deskripsi_keluhan');

            $table->enum('status', ['Belum Diproses', 'Diproses', 'Selesai'])
                  ->default('Belum Diproses');

            // lampiran gambar (multiple) -> simpan path array dalam JSON
            $table->json('lampiran')->nullable();

            // admin penangan (login breeze = users)
            $table->foreignId('id_admin')->nullable()
                  ->constrained('users')
                  ->nullOnDelete();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengaduan');
    }
};


