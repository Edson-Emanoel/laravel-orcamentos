<?php

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Schema;

uses(RefreshDatabase::class);

it('cria a tabela de materiais com os campos esperados', function () {
    expect(Schema::hasTable('materiais'))->toBeTrue();

    expect(Schema::hasColumns('materiais', [
        'id',
        'nome',
        'categoria',
        'unidade',
        'quantidade',
        'preco_referencia',
        'ativo',
        'created_at',
        'updated_at',
    ]))->toBeTrue();
});

it('cria a tabela de servicos com os campos esperados', function () {
    expect(Schema::hasTable('servicos'))->toBeTrue();

    expect(Schema::hasColumns('servicos', [
        'id',
        'nome',
        'descricao',
        'categoria',
        'unidade_cobranca',
        'preco_sugerido',
        'ativo',
        'created_at',
        'updated_at',
    ]))->toBeTrue();
});

it('cria a tabela de orcamentos com os relacionamentos esperados', function () {
    expect(Schema::hasTable('orcamentos'))->toBeTrue();

    expect(Schema::hasColumns('orcamentos', [
        'id',
        'servico_id',
        'material_id',
        'created_at',
        'updated_at',
    ]))->toBeTrue();
});
