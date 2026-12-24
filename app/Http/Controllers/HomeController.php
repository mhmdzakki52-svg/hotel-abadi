<?php

namespace App\Http\Controllers;

use App\Models\TipeKamar;

class HomeController extends Controller
{
    public function index()
    {
        $tipeKamar = TipeKamar::withCount('kamar')->orderBy('harga')->get();

        return view('beranda', compact('tipeKamar'));
    }
}