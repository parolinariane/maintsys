<?php

/**
 * ROTAS: web.php — MaintSys
 *
 * Todas as rotas do sistema estão aqui.
 * Organização:
 * - Rotas públicas (sem autenticação)
 * - Dashboard (apenas autenticado)
 * - CRUD de máquinas e técnicos (apenas autenticado)
 * - Autenticação (em auth.php)
 */

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MaquinaController;
use App\Http\Controllers\TecnicoController;
use Illuminate\Support\Facades\Auth;

// GET  /         → Redireciona para dashboard se autenticado, ou welcome
// Sem autenticação obrigatória
Route::get('/', function () {
    if (Auth::check()) {
    return redirect()->route('dashboard');
}
    return view('welcome');
});

// ========================================
// DASHBOARD
// ========================================

// GET  /dashboard          → DashboardController@index
// Mostrar painel com stats e alertas de máquinas
// Middleware: auth + verified
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware(['auth', 'verified'])
    ->name('dashboard');

// Rotas protegidas por autenticação
Route::middleware('auth')->group(function () {

    // ========================================
    // MÁQUINAS (CRUD)
    // ========================================

    // GET    /maquinas           → Listar todas as máquinas
    // GET    /maquinas/create    → Formulário de criar máquina
    // POST   /maquinas           → Salvar nova máquina
    // GET    /maquinas/{id}      → Ver detalhes da máquina
    // GET    /maquinas/{id}/edit → Formulário de editar máquina
    // PUT    /maquinas/{id}      → Salvar alterações da máquina
    // DELETE /maquinas/{id}      → Deletar máquina
    Route::get('/maquinas', [MaquinaController::class, 'index'])->name('maquinas.index');
    Route::get('/maquinas/create', [MaquinaController::class, 'create'])->name('maquinas.create');
    Route::post('/maquinas', [MaquinaController::class, 'store'])->name('maquinas.store');
    Route::get('/maquinas/{id}', [MaquinaController::class, 'show'])->name('maquinas.show');
    Route::get('/maquinas/{id}/edit', [MaquinaController::class, 'edit'])->name('maquinas.edit');
    Route::put('/maquinas/{id}', [MaquinaController::class, 'update'])->name('maquinas.update');
    Route::delete('/maquinas/{id}', [MaquinaController::class, 'destroy'])->name('maquinas.destroy');

    // ========================================
    // TÉCNICOS (CRUD)
    // ========================================

    // GET    /tecnicos           → Listar todos os técnicos
    // GET    /tecnicos/create    → Formulário de criar técnico
    // POST   /tecnicos           → Salvar novo técnico + criar User associado
    // GET    /tecnicos/{id}      → Ver detalhes do técnico
    // GET    /tecnicos/{id}/edit → Formulário de editar técnico
    // PUT    /tecnicos/{id}      → Salvar alterações do técnico + User
    // DELETE /tecnicos/{id}      → Deletar técnico
    Route::get('/tecnicos', [TecnicoController::class, 'index'])->name('tecnicos.index');
    Route::get('/tecnicos/create', [TecnicoController::class, 'create'])->name('tecnicos.create');
    Route::post('/tecnicos', [TecnicoController::class, 'store'])->name('tecnicos.store');
    Route::get('/tecnicos/{id}', [TecnicoController::class, 'show'])->name('tecnicos.show');
    Route::get('/tecnicos/{id}/edit', [TecnicoController::class, 'edit'])->name('tecnicos.edit');
    Route::put('/tecnicos/{id}', [TecnicoController::class, 'update'])->name('tecnicos.update');
    Route::delete('/tecnicos/{id}', [TecnicoController::class, 'destroy'])->name('tecnicos.destroy');
});

require __DIR__.'/auth.php';
