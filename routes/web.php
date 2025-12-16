<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController; // Importante: Avisar onde está o arquivo

// Quando acessar a raiz '/', chame o método 'index' do HomeController
Route::get('/', [HomeController::class, 'index']);