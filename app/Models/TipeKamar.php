<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class TipeKamar extends Model
{
    protected $table = 'tipe_kamar';
    protected $fillable = ['nama', 'deskripsi', 'harga', 'kapasitas', 'foto'];

    public function kamar()
    {
        return $this->hasMany(Kamar::class);
    }
}