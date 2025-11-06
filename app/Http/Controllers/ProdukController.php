<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request; 
// TIDAK ADA 'use App\Http\Controllers\ProdukController;'

class ProdukController extends Controller
{
    // --- TAMBAHKAN FUNGSI INDEX() INI ---
    public function index() 
    { 
        $produk = "Aqua 1lt"; 
        return view('produk', compact('produk')); 
    }

    public function show()
    {
        $produk = ["Aqua 1lt", "Beer", "Ayam Geprek", "Buku Motivasi", "React"];
        return view('show', compact('produk')); 
    }

    public function show1()
    {
        $produk = ["Aqua 1lt", "Beer", "Ayam Geprek", "Buku Motivasi", "React"];
        return view('show1', compact('produk')); 
    }
}