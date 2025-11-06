<?php

// routes/web.php

// routes/web.php

use App\Http\Controllers\ProdukController;
use Illuminate\Support\Facades\Route;

Route::get('/produk', [ProdukController::class, 'index']);

// Route lama (mengarah ke show.blade.php yang berisi perulangan)
Route::get('/produk/show', [ProdukController::class, 'show']);

// --- TAMBAHKAN ROUTE BARU INI ---
// Akan mengarah ke show1.blade.php yang berisi percabangan
Route::get('/produk/show1', [ProdukController::class, 'show1']);

// routes/web.php

// ... (route-route sebelumnya)

// --- TAMBAHKAN ROUTE INI ---
Route::get('/halaman', function() {
    $title = 'halaman';
    $content = 'harry potter and the deathly hallows: part 2';
    
    // Panggil view 'content.halaman' (folder content, file halaman.blade.php)
    return view('content.halaman', compact('title', 'content'));
});