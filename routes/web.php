<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('materiais.web.index')
        : redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.attempt');
    Route::get('/cadastro', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/cadastro', [AuthController::class, 'register'])->name('register.store');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/materiais', [MaterialController::class, 'index'])->name('materiais.web.index');
    Route::get('/materiais/novo', [MaterialController::class, 'create'])->name('materiais.web.create');
    Route::post('/materiais', [MaterialController::class, 'store'])->name('materiais.web.store');
    Route::get('/materiais/{material}', [MaterialController::class, 'show'])->name('materiais.web.show');
    Route::get('/materiais/{material}/editar', [MaterialController::class, 'edit'])->name('materiais.web.edit');
    Route::put('/materiais/{material}', [MaterialController::class, 'update'])->name('materiais.web.update');
    Route::delete('/materiais/{material}', [MaterialController::class, 'destroy'])->name('materiais.web.destroy');

    Route::get('/servicos', [ServicoController::class, 'index'])->name('servicos.web.index');
    Route::get('/servicos/novo', [ServicoController::class, 'create'])->name('servicos.web.create');
    Route::post('/servicos', [ServicoController::class, 'store'])->name('servicos.web.store');
    Route::get('/servicos/{servico}', [ServicoController::class, 'show'])->name('servicos.web.show');
    Route::get('/servicos/{servico}/editar', [ServicoController::class, 'edit'])->name('servicos.web.edit');
    Route::put('/servicos/{servico}', [ServicoController::class, 'update'])->name('servicos.web.update');
    Route::delete('/servicos/{servico}', [ServicoController::class, 'destroy'])->name('servicos.web.destroy');

    Route::get('/orcamentos', [OrcamentoController::class, 'index'])->name('orcamentos.web.index');
    Route::get('/orcamentos/novo', [OrcamentoController::class, 'create'])->name('orcamentos.web.create');
    Route::post('/orcamentos', [OrcamentoController::class, 'store'])->name('orcamentos.web.store');
    Route::get('/orcamentos/{orcamento}', [OrcamentoController::class, 'show'])->name('orcamentos.web.show');
    Route::get('/orcamentos/{orcamento}/editar', [OrcamentoController::class, 'edit'])->name('orcamentos.web.edit');
    Route::put('/orcamentos/{orcamento}', [OrcamentoController::class, 'update'])->name('orcamentos.web.update');
    Route::delete('/orcamentos/{orcamento}', [OrcamentoController::class, 'destroy'])->name('orcamentos.web.destroy');
});
