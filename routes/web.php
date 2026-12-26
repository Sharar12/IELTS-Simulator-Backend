<?php

use Illuminate\Support\Facades\Route;

Route::get('/', fn () => response()->json(['name' => 'IELTS Simulator API', 'status' => 'ok']));
