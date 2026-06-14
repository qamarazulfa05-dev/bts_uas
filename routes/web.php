<?php
use App\Http\Controllers\MemberController;
use App\Http\Controllers\GalleryController;

Route::get('/', function () {
    return view('dashboard');
});

Route::resource('members', MemberController::class);
Route::resource('galleries', GalleryController::class);