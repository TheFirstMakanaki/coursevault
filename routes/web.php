<?php

use App\Http\Controllers\DocumentController;
use Illuminate\Support\Facades\Route;

Route::get('/', [DocumentController::class, 'welcome'])->name('welcome');
Route::get('/materials', [DocumentController::class, 'index'])->name('documents.index');
Route::get('/upload', [DocumentController::class, 'create'])->name('documents.create');
Route::post('/upload', [DocumentController::class, 'store'])->name('documents.store');
Route::get('/download/{id}', [DocumentController::class, 'download'])->name('documents.download');
Route::delete('/delete/{id}', [DocumentController::class, 'destroy'])->name('documents.destroy');
