<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class ClientsTest extends TestCase
{
    /**
     * A basic feature test example.
     */
    use RefreshDatabase, WithFaker;
    protected function setUp(): void
    {
        parent::setUp();
        $this->faker = \Faker\Factory::create('pt_BR');
    }
    public function test_create_client(): void
    {
        $data = [
            'nome' => $this->faker->name,
            'email' => $this->faker->email,
            'cnpj' => '11.111.111/0001-11',
            'observacao' => $this->faker->text,
            'valor_contrato' => 10.50,
            'endereco' => [
                'logradouro' => $this->faker->streetName,
                'numero' => $this->faker->buildingNumber,
                'cep' => $this->faker->postcode,
                'complemento' => $this->faker->word,
                'bairro' => $this->faker->word,
                'cidade' => $this->faker->city
            ]
        ];
        $response = $this->postJson('/clientes', $data);
        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Cliente cadastrado com sucesso!'
            ])
            ->assertJsonFragment([
                'nome' => $data['nome'],
                'email' => $data['email'],
                'cnpj' => $data['cnpj'],
            ]);

        $this->assertDatabaseHas('clients', [
            'email' => $data['email'],
        ]);
        $this->assertDatabaseHas('addresses', [
            'logradouro' => $data['endereco']['logradouro'],
        ]);

    }
}
