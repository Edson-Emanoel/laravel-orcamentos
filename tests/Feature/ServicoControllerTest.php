<?php

use App\Models\Servico;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lista os servicos cadastrados', function () {
    Servico::create([
        'nome' => 'Pintura',
        'descricao' => 'Pintura interna',
        'categoria' => 'Acabamento',
        'unidade_cobranca' => 'Metro quadrado',
        'preco_sugerido' => 25.50,
        'ativo' => true,
    ]);

    $response = $this->getJson('/api/servicos');

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.nome', 'Pintura');
});

it('cria um servico com os dados validos', function () {
    $response = $this->postJson('/api/servicos', [
        'nome' => 'Instalacao eletrica',
        'descricao' => 'Instalacao de pontos de energia',
        'categoria' => 'Eletrica',
        'unidade_cobranca' => 'Ponto',
        'preco_sugerido' => 90.00,
    ]);

    $response->assertCreated()
        ->assertJsonPath('nome', 'Instalacao eletrica')
        ->assertJsonPath('ativo', true);

    $this->assertDatabaseHas('servicos', [
        'nome' => 'Instalacao eletrica',
        'categoria' => 'Eletrica',
        'unidade_cobranca' => 'Ponto',
    ]);
});

it('atualiza um servico existente', function () {
    $servico = Servico::create([
        'nome' => 'Alvenaria',
        'categoria' => 'Estrutura',
        'ativo' => true,
    ]);

    $response = $this->putJson("/api/servicos/{$servico->id}", [
        'descricao' => 'Execucao de paredes',
        'preco_sugerido' => 180.75,
        'ativo' => false,
    ]);

    $response->assertOk()
        ->assertJsonPath('descricao', 'Execucao de paredes')
        ->assertJsonPath('preco_sugerido', '180.75')
        ->assertJsonPath('ativo', false);

    $this->assertDatabaseHas('servicos', [
        'id' => $servico->id,
        'ativo' => false,
    ]);
});

it('remove um servico existente', function () {
    $servico = Servico::create([
        'nome' => 'Impermeabilizacao',
        'categoria' => 'Acabamento',
        'ativo' => true,
    ]);

    $this->deleteJson("/api/servicos/{$servico->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('servicos', [
        'id' => $servico->id,
    ]);
});
