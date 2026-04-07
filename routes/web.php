<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PostulanteController;


Route::get('/', function () {
    return redirect()->route('postulantes.index');
});

//rutas
Route::prefix('postulantes')->group(function () {
    Route::get('/', [PostulanteController::class, 'index'])->name('postulantes.index');
    Route::post('/', [PostulanteController::class, 'store'])->name('postulantes.store');
    Route::get('/{id}/edit', [PostulanteController::class, 'edit'])->name('postulantes.edit');
    Route::put('/{id}', [PostulanteController::class, 'update'])->name('postulantes.update');
    Route::delete('/{id}', [PostulanteController::class, 'destroy'])->name('postulantes.destroy');
    Route::patch('/{id}/estado', [PostulanteController::class, 'updateEstado'])->name('postulantes.updateEstado');
    Route::get('/{id}/perfil', [PostulanteController::class, 'show'])->name('postulantes.show');
    Route::put('/{id}/detalle', [PostulanteController::class, 'updateDetalle'])->name('postulantes.updateDetalle');
    Route::get('/exportar-postulantes', [PostulanteController::class, 'exportarExcel'])->name('postulantes.exportar');
});