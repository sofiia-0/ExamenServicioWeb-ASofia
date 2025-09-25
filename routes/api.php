<?php

use App\Http\Controllers\ProductoController;

Route::get('/productos', [ProductoController::class, 'index']);
