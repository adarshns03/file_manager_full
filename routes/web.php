<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\FileController;

Route::get('/', function () {
    return view('welcome');
});

Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {

    Route::get('/dashboard', function () {
        $documents = \App\Models\Uploadtable::orderBy('created_at', 'desc')->get();
        return view('dashboard', compact('documents'));
    })->name('dashboard');

    Route::post('/files', [FileController::class, 'store'])->name('files.store');
    Route::post('/files/{id}', [FileController::class, 'update'])->name('files.update');
    Route::delete('/files/{id}', [FileController::class, 'destroy'])->name('files.destroy');

    Route::get('/files', [FileController::class, 'index'])->name('files.index');

    Route::get('/files/{id}/download', [FileController::class, 'download'])->name('files.download');

});
