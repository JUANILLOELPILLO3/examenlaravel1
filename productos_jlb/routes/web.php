<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProductoJLBController;

Route::get('/', function () {
    return redirect()->route('productos.index');
});

Route::resource('productos', ProductoJLBController::class);
