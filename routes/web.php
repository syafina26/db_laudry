<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('admin.login');
})->name('login');

Route::get('logout', [App\Http\Controllers\LoginController::class, 'logout'])->name('logout');

Route::post('action-login', [App\Http\Controllers\LoginController::class, 'actionLogin'])->name('login.action');

Route::get('dashboard-admin', function () {
    return view('admin.administrator.index');
})->middleware(['auth', 'administrator']);

Route::get('dashboard-operator', function () {
    return view('admin.operator.index');
})->middleware(['auth', 'operator']);
