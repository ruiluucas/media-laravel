<?php

use App\Http\Controllers\AlunoController;
use App\Http\Controllers\ProvaController;
use App\Http\Controllers\TurmaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect()->route('turmas.create');
})->name('home');

Route::get('/turmas/criar', [TurmaController::class, 'create'])->name('turmas.create');
Route::post('/turmas', [TurmaController::class, 'store'])->name('turmas.store');

Route::get('/alunos/criar', [AlunoController::class, 'create'])->name('alunos.create');
Route::post('/alunos', [AlunoController::class, 'store'])->name('alunos.store');

Route::get('/notas/criar', [ProvaController::class, 'create'])->name('provas.create');
Route::post('/notas', [ProvaController::class, 'store'])->name('provas.store');
Route::patch('/notas/{prova}/recuperacao', [ProvaController::class, 'storeRecuperacao'])->name('provas.recuperacao.store');
