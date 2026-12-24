<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tipe_kamar', function (Blueprint $table) {
            $table->id();
            $table->string('nama');
            $table->text('deskripsi')->nullable();
            $table->unsignedInteger('harga');
            $table->unsignedTinyInteger('kapasitas');
            $table->string('foto')->nullable();
            $table->timestamps();
        });

        Schema::create('kamar', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tipe_kamar_id')->constrained('tipe_kamar')->cascadeOnDelete();
            $table->string('nomor')->unique();
            $table->enum('status', ['tersedia', 'perbaikan'])->default('tersedia');
            $table->timestamps();
        });

        Schema::create('reservasi', function (Blueprint $table) {
            $table->id();
            $table->string('kode_booking')->unique();
            $table->foreignId('kamar_id')->constrained('kamar');
            $table->string('nama_tamu');
            $table->string('email');
            $table->string('no_hp', 20);
            $table->date('check_in');
            $table->date('check_out');
            $table->unsignedInteger('total_harga');
            $table->enum('status', ['menunggu', 'dikonfirmasi', 'selesai', 'batal'])->default('menunggu');
            $table->timestamps();
        });

        Schema::create('pembayaran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('reservasi_id')->constrained('reservasi')->cascadeOnDelete();
            $table->unsignedInteger('jumlah');
            $table->enum('metode', ['transfer', 'tunai']);
            $table->enum('status', ['belum_lunas', 'lunas'])->default('belum_lunas');
            $table->dateTime('dibayar_pada')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembayaran');
        Schema::dropIfExists('reservasi');
        Schema::dropIfExists('kamar');
        Schema::dropIfExists('tipe_kamar');
    }
};