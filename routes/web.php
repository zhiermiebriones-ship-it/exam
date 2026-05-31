<?php

// routes/web.php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\RecordController;

// This makes the homepage redirect to /records
Route::get('/', function () {
    return redirect('/records');
});

Route::get('/records', [RecordController::class, 'index']);
Route::get('/records/{id}', [RecordController::class, 'show']);