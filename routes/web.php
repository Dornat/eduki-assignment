<?php

use App\Http\Controllers\VoucherController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json(['message' => 'Not Found'], 404);
});

//Route::post('generate', [VoucherController::class, 'generate']);
