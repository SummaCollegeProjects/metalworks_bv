<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

// Vendor simple CRUD (Read + Create)
Route::get('/vendors', [App\Http\Controllers\VendorController::class, 'index'])->name('vendors.index');
Route::get('/vendors/create', [App\Http\Controllers\VendorController::class, 'create'])->name('vendors.create');
Route::post('/vendors', [App\Http\Controllers\VendorController::class, 'store'])->name('vendors.store');
