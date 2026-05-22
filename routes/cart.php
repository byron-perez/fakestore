<?php

use App\UI\Cart\Controllers\CartController;
use Illuminate\Support\Facades\Route;

Route::resource('carts', CartController::class);
