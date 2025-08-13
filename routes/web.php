<?php

use App\Http\Controllers\HandsetController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return ['Laravel' => app()->version()];
});


Route::get('/handsets', [HandsetController::class, 'showHandsets'])->name('handsets');

require __DIR__.'/auth.php';
