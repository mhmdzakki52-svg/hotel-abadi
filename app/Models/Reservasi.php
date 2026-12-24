<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    protected $table = 'reservasi';
    protected $fillable = ['kode_booking', 'kamar_id', 'nama_tamu', 'email', 'no_hp', 'check_in', 'check_out', 'total_harga', 'status'];
    protected $casts = ['check_in' => 'date', 'check_out' => 'date'];

    public function kamar()
    {
        return $this->belongsTo(Kamar::class);
    }

    public function pembayaran()
    {
        return $this->hasOne(Pembayaran::class);
    }
}