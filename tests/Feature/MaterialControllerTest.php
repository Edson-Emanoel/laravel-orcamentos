<?php

use App\Models\Material;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

it('lista os materiais cadastrados', function () {
    Material::create([
        'nome' => 'Cimento',
        'categoria' => 'Construcao',
        'unidade' => 'Saco',
        'quantidade' => 15,
        'preco_referencia' => 39.90,
        'ativo' => true,
    ]);

    $response = $this->getJson('/api/materiais');

    $response->assertOk()
        ->assertJsonCount(1)
        ->assertJsonPath('0.nome', 'Cimento')
        ->assertJsonPath('0.quantidade', '15.00');
});

it('cria um material com os dados validos', function () {
    $response = $this->postJson('/api/materiais', [
        'nome' => 'Areia',
        'categoria' => 'Construcao',
        'unidade' => 'Metro cubico',
        'quantidade' => 8.5,
        'preco_referencia' => 120.50,
    ]);

    $response->assertCreated()
        ->assertJsonPath('nome', 'Areia')
        ->assertJsonPath('quantidade', '8.50')
        ->assertJsonPath('ativo', true);

    $this->assertDatabaseHas('materiais', [
        'nome' => 'Areia',
        'categoria' => 'Construcao',
        'unidade' => 'Metro cubico',
        'quantidade' => 8.5,
    ]);
});

it('atualiza um material existente', function () {
    $material = Material::create([
        'nome' => 'Brita',
        'categoria' => 'Construcao',
        'unidade' => 'Tonelada',
        'quantidade' => 3,
        'ativo' => true,
    ]);

    $response = $this->putJson("/api/materiais/{$material->id}", [
        'quantidade' => 12.25,
        'preco_referencia' => 210.75,
        'ativo' => false,
    ]);

    $response->assertOk()
        ->assertJsonPath('quantidade', '12.25')
        ->assertJsonPath('preco_referencia', '210.75')
        ->assertJsonPath('ativo', false);

    $this->assertDatabaseHas('materiais', [
        'id' => $material->id,
        'quantidade' => 12.25,
        'ativo' => false,
    ]);
});

it('remove um material existente', function () {
    $material = Material::create([
        'nome' => 'Tijolo',
        'categoria' => 'Alvenaria',
        'unidade' => 'Unidade',
        'quantidade' => 100,
        'ativo' => true,
    ]);

    $this->deleteJson("/api/materiais/{$material->id}")
        ->assertNoContent();

    $this->assertDatabaseMissing('materiais', [
        'id' => $material->id,
    ]);
});
