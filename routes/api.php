<?php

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

Route::apiResource('categorias-materiais', CategoriaMaterialController::class)
    ->parameters(['categorias-materiais' => 'categoriaMaterial']);

Route::apiResource('categorias-servicos', CategoriaServicoController::class)
    ->parameters(['categorias-servicos' => 'categoriaServico']);

Route::apiResource('categorias-financeiras', CategoriaFinanceiraController::class)
    ->parameters(['categorias-financeiras' => 'categoriaFinanceira']);

Route::apiResource('clientes', ClienteController::class)
    ->parameters(['clientes' => 'cliente']);

Route::apiResource('obras', ObraController::class)
    ->parameters(['obras' => 'obra']);

Route::apiResource('materiais', MaterialController::class)
    ->parameters(['materiais' => 'material']);

Route::apiResource('servicos', ServicoController::class)
    ->parameters(['servicos' => 'servico']);

Route::apiResource('orcamentos', OrcamentoController::class)
    ->parameters(['orcamentos' => 'orcamento']);

Route::apiResource('transacoes', TransacaoController::class)
    ->parameters(['transacoes' => 'transacao']);

Route::apiResource('lancamentos-financeiros', LancamentoFinanceiroController::class)
    ->parameters(['lancamentos-financeiros' => 'lancamentoFinanceiro']);
