<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json([
    'message' => 'Toko Roti Babeh API. Gunakan prefix /api',
]));