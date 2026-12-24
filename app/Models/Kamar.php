<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Kamar extends Model
{
    protected $table = 'kamar';
    protected $fillable = ['tipe_kamar_id', 'nomor', 'status'];

    public function tipeKamar()
    {
        return $this->belongsTo(TipeKamar::class);
    }

    public function reservasi()
    {
        return $this->hasMany(Reservasi::class);
    }
}