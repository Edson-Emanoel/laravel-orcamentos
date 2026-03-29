<?php

use App\Models\Material;
use App\Models\Orcamento;
use App\Models\Servico;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

function criarMaterial(): Material
{
    return Material::create([
        'nome' => 'Cimento',
        'categoria' => 'Construcao',
        'unidade' => 'Saco',
        'preco_referencia' => 39.90,
        'ativo' => true,
    ]);
}

function criarServico(): Servico
{
    return Servico::create([
        'nome' => 'Alvenaria',
        'descricao' => 'Execucao de parede',
        'categoria' => 'Estrutura',
        'unidade_cobranca' => 'Metro quadrado',
        'preco_sugerido' => 120.00,
        'ativo' => true,
    ]);
}

it('lista os orcamentos cadastrados com relacionamentos', function () {
    $material = criarMaterial();
    $servico = criarServico();

    Orcamento::create([
        'servico_id' => $servico->id,
        'material_id' => $material->id,
    ]);

    $response = $this->getJson('/api/orcamentos');

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.servico.id', $servico->id)
        ->assertJsonPath('0.material.id', $material->id);
});

it('cria um orcamento com os dados validos', function () {
    $material = criarMaterial();
    $servico = criarServico();

    $response = $this->postJson('/api/orcamentos', [
        'servico_id' => $servico->id,
        'material_id' => $material->id,
    ]);

    $response->assertCreated()
        ->assertJsonPath('servico_id', $servico->id)
        ->assertJsonPath('material_id', $material->id)
        ->assertJsonPath('servico.id', $servico->id)
        ->assertJsonPath('material.id', $material->id);

    $this->assertDatabaseHas('orcamentos', [
        'servico_id' => $servico->id,
        'material_id' => $material->id,
    ]);
});

it('atualiza um orcamento existente', function () {
    $materialOriginal = criarMaterial();
    $servicoOriginal = criarServico();

    $novoMaterial = Material::create([
        'nome' => 'Areia',
        'categoria' => 'Construcao',
        'unidade' => 'Metro cubico',
        'preco_referencia' => 100.00,
        'ativo' => true,
    ]);

    $novoServico = Servico::create([
        'nome' => 'Pintura',
        'descricao' => 'Pintura interna',
        'categoria' => 'Acabamento',
        'unidade_cobranca' => 'Metro quadrado',
        'preco_sugerido' => 30.00,
        'ativo' => true,
    ]);

    $orcamento = Orcamento::create([
        'servico_id' => $servicoOriginal->id,
        'material_id' => $materialOriginal->id,
    ]);

    $response = $this->putJson("/api/orcamentos/{$orcamento->id}", [
        'servico_id' => $novoServico->id,
        'material_id' => $novoMaterial->id,
    ]);

    $response->assertOk()
        ->assertJsonPath('servico_id', $novoServico->id)
        ->assertJsonPath('material_id', $novoMaterial->id)
        ->assertJsonPath('servico.id', $novoServico->id)
        ->assertJsonPath('material.id', $novoMaterial->id);

    $this->assertDatabaseHas('orcamentos', [
        'id' => $orcamento->id,
        'servico_id' => $novoServico->id,
        'material_id' => $novoMaterial->id,
    ]);
});

it('remove um orcamento existente', function () {
    $material = criarMaterial();
    $servico = criarServico();

    $orcamento = Orcamento::create([
        'servico_id' => $servico->id,
        'material_id' => $material->id,
    ]);

    $this->deleteJson("/api/orcamentos/{$orcamento->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('orcamentos', [
        'id' => $orcamento->id,
    ]);
});
