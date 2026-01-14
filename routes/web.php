<?php

use App\Http\Controllers\DocumentoController;
use App\Http\Controllers\CategoriaController;
use App\Http\Controllers\VersaoController;
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return redirect()->route('documentos.index');
})->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    Route::resource('categorias', CategoriaController::class);

    Route::resource('documentos', DocumentoController::class);

    Route::post('/documentos/{documento}/nova-versao', [DocumentoController::class, 'novaVersao'])
        ->name('documentos.nova-versao');

    Route::get('/documentos/{documento}/download', [DocumentoController::class, 'download'])
        ->name('documentos.download');

    Route::get('/relatorios', [DocumentoController::class, 'relatorios'])
        ->name('documentos.relatorios');

    Route::get('/documentos/{documento}/visualizar-arquivo', [DocumentoController::class, 'visualizarArquivo'])
        ->name('documentos.visualizar-arquivo')
        ->middleware('auth'); // Só usuários logados


    Route::delete('/versoes/{versao}', [VersaoController::class, 'destroy'])
        ->name('versoes.destroy');

    Route::post('/versoes/{versao}/restaurar', [VersaoController::class, 'restaurar'])
        ->name('versoes.restaurar');

    Route::get('/versoes/{versao}/download', [VersaoController::class, 'download'])
        ->name('versoes.download');
});


require __DIR__ . '/auth.php';
