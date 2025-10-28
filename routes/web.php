<?php

use App\Http\Controllers\EvdsController;


Route::get('/', [EvdsController::class, 'index'])->name('evds.index');
