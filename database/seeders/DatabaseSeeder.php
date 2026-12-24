<?php

namespace Database\Seeders;

use App\Models\TipeKamar;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@hotel.test'],
            ['name' => 'Admin', 'password' => bcrypt('admin12345')]
        );

        $data = [
            ['Standard', 'Kamar nyaman untuk istirahat singkat.', 300000, 2, ['101', '102', '103']],
            ['Deluxe', 'Kamar lebih luas dengan pemandangan kota.', 500000, 2, ['201', '202']],
            ['Family', 'Kamar besar untuk keluarga.', 750000, 4, ['301', '302']],
        ];

        foreach ($data as [$nama, $deskripsi, $harga, $kapasitas, $nomor]) {
            $tipe = TipeKamar::updateOrCreate(
                ['nama' => $nama],
                compact('deskripsi', 'harga', 'kapasitas')
            );

            foreach ($nomor as $n) {
                $tipe->kamar()->updateOrCreate(['nomor' => $n]);
            }
        }
    }
}