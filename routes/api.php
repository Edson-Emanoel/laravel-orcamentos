<?php

use App\Http\Controllers\MaterialController;
use App\Http\Controllers\OrcamentoController;
use App\Http\Controllers\ServicoController;
use Illuminate\Support\Facades\Route;

Route::apiResource('materiais', MaterialController::class)
    ->parameters(['materiais' => 'material']);

Route::apiResource('servicos', ServicoController::class)
    ->parameters(['servicos' => 'servico']);

Route::apiResource('orcamentos', OrcamentoController::class)
    ->parameters(['orcamentos' => 'orcamento']);
