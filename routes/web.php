<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\CategoriaFinanceiraController;
use App\Http\Controllers\CategoriaMaterialController;
use App\Http\Controllers\CategoriaServicoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\LancamentoFinanceiroController;
use App\Http\Controllers\MaterialController;
use App\Http\Controllers\ObraController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\TransacaoController;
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

    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.web.index');
    Route::get('/clientes/novo', [ClienteController::class, 'create'])->name('clientes.web.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.web.store');
    Route::get('/clientes/{cliente}', [ClienteController::class, 'show'])->name('clientes.web.show');
    Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('clientes.web.edit');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.web.update');
    Route::delete('/clientes/{cliente}', [ClienteController::class, 'destroy'])->name('clientes.web.destroy');

    Route::get('/obras', [ObraController::class, 'index'])->name('obras.web.index');
    Route::get('/obras/novo', [ObraController::class, 'create'])->name('obras.web.create');
    Route::post('/obras', [ObraController::class, 'store'])->name('obras.web.store');
    Route::get('/obras/{obra}', [ObraController::class, 'show'])->name('obras.web.show');
    Route::get('/obras/{obra}/editar', [ObraController::class, 'edit'])->name('obras.web.edit');
    Route::put('/obras/{obra}', [ObraController::class, 'update'])->name('obras.web.update');
    Route::delete('/obras/{obra}', [ObraController::class, 'destroy'])->name('obras.web.destroy');

    Route::get('/transacoes', [TransacaoController::class, 'index'])->name('transacoes.web.index');
    Route::get('/transacoes/novo', [TransacaoController::class, 'create'])->name('transacoes.web.create');
    Route::post('/transacoes', [TransacaoController::class, 'store'])->name('transacoes.web.store');
    Route::get('/transacoes/{transacao}', [TransacaoController::class, 'show'])->name('transacoes.web.show');
    Route::get('/transacoes/{transacao}/editar', [TransacaoController::class, 'edit'])->name('transacoes.web.edit');
    Route::put('/transacoes/{transacao}', [TransacaoController::class, 'update'])->name('transacoes.web.update');
    Route::delete('/transacoes/{transacao}', [TransacaoController::class, 'destroy'])->name('transacoes.web.destroy');

    Route::get('/lancamentos-financeiros', [LancamentoFinanceiroController::class, 'index'])->name('lancamentos-financeiros.web.index');
    Route::get('/lancamentos-financeiros/novo', [LancamentoFinanceiroController::class, 'create'])->name('lancamentos-financeiros.web.create');
    Route::post('/lancamentos-financeiros', [LancamentoFinanceiroController::class, 'store'])->name('lancamentos-financeiros.web.store');
    Route::get('/lancamentos-financeiros/{lancamentoFinanceiro}', [LancamentoFinanceiroController::class, 'show'])->name('lancamentos-financeiros.web.show');
    Route::get('/lancamentos-financeiros/{lancamentoFinanceiro}/editar', [LancamentoFinanceiroController::class, 'edit'])->name('lancamentos-financeiros.web.edit');
    Route::put('/lancamentos-financeiros/{lancamentoFinanceiro}', [LancamentoFinanceiroController::class, 'update'])->name('lancamentos-financeiros.web.update');
    Route::delete('/lancamentos-financeiros/{lancamentoFinanceiro}', [LancamentoFinanceiroController::class, 'destroy'])->name('lancamentos-financeiros.web.destroy');

    Route::get('/categorias-materiais', [CategoriaMaterialController::class, 'index'])->name('categorias-materiais.web.index');
    Route::get('/categorias-materiais/novo', [CategoriaMaterialController::class, 'create'])->name('categorias-materiais.web.create');
    Route::post('/categorias-materiais', [CategoriaMaterialController::class, 'store'])->name('categorias-materiais.web.store');
    Route::get('/categorias-materiais/{categoriaMaterial}', [CategoriaMaterialController::class, 'show'])->name('categorias-materiais.web.show');
    Route::get('/categorias-materiais/{categoriaMaterial}/editar', [CategoriaMaterialController::class, 'edit'])->name('categorias-materiais.web.edit');
    Route::put('/categorias-materiais/{categoriaMaterial}', [CategoriaMaterialController::class, 'update'])->name('categorias-materiais.web.update');
    Route::delete('/categorias-materiais/{categoriaMaterial}', [CategoriaMaterialController::class, 'destroy'])->name('categorias-materiais.web.destroy');

    Route::get('/categorias-servicos', [CategoriaServicoController::class, 'index'])->name('categorias-servicos.web.index');
    Route::get('/categorias-servicos/novo', [CategoriaServicoController::class, 'create'])->name('categorias-servicos.web.create');
    Route::post('/categorias-servicos', [CategoriaServicoController::class, 'store'])->name('categorias-servicos.web.store');
    Route::get('/categorias-servicos/{categoriaServico}', [CategoriaServicoController::class, 'show'])->name('categorias-servicos.web.show');
    Route::get('/categorias-servicos/{categoriaServico}/editar', [CategoriaServicoController::class, 'edit'])->name('categorias-servicos.web.edit');
    Route::put('/categorias-servicos/{categoriaServico}', [CategoriaServicoController::class, 'update'])->name('categorias-servicos.web.update');
    Route::delete('/categorias-servicos/{categoriaServico}', [CategoriaServicoController::class, 'destroy'])->name('categorias-servicos.web.destroy');

    Route::get('/categorias-financeiras', [CategoriaFinanceiraController::class, 'index'])->name('categorias-financeiras.web.index');
    Route::get('/categorias-financeiras/novo', [CategoriaFinanceiraController::class, 'create'])->name('categorias-financeiras.web.create');
    Route::post('/categorias-financeiras', [CategoriaFinanceiraController::class, 'store'])->name('categorias-financeiras.web.store');
    Route::get('/categorias-financeiras/{categoriaFinanceira}', [CategoriaFinanceiraController::class, 'show'])->name('categorias-financeiras.web.show');
    Route::get('/categorias-financeiras/{categoriaFinanceira}/editar', [CategoriaFinanceiraController::class, 'edit'])->name('categorias-financeiras.web.edit');
    Route::put('/categorias-financeiras/{categoriaFinanceira}', [CategoriaFinanceiraController::class, 'update'])->name('categorias-financeiras.web.update');
    Route::delete('/categorias-financeiras/{categoriaFinanceira}', [CategoriaFinanceiraController::class, 'destroy'])->name('categorias-financeiras.web.destroy');
});
