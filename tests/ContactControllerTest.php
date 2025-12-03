<?php

namespace Tests;

use Laravel\Lumen\Testing\DatabaseMigrations;
use Laravel\Lumen\Testing\DatabaseTransactions;
use TestCase;

class ContactControllerTest extends TestCase
{
    /**
     * Teste para listar todos os contatos
    */
    public function testGetAllContacts()
    {
        $this->get('/api/contacts')
        ->seeStatusCode(200)
        ->seeJsonStructure([
            'success',
            'data'=>[
                '*'=>[
                    'id',
                    'nome',
                    'telefone',
                    'endereco',
                    'assunto'
                ]
            ]
        ]);
    }
/**
     * Teste para buscar um contato existente
     */
    public function testGetExistingContact()
    {
        $this->get('/api/contacts/1')
            ->seeStatusCode(200)
            ->seeJsonStructure([
                'success',
                'data' => [
                    'id',
                    'nome',
                    'telefone',
                    'endereco',
                    'assunto'
                ]
            ])
            ->seeJson([
                'success' => true
            ]);
    }

    /**
     * Teste para buscar um contato não existente
     */
    public function testGetNonExistingContact()
    {
        $this->get('/api/contacts/999')
            ->seeStatusCode(404)
            ->seeJson([
                'success' => false,
                'message' => 'Contato não encontrado'
            ]);
    }

    /**
     * Teste para criar um novo contato com dados válidos
     */
    public function testCreateContactWithValidData()
    {
        $contactData = [
            'nome' => 'Teste Silva',
            'telefone' => '(11) 1234-5678',
            'endereco' => 'Rua Teste, 123 - São Paulo, SP',
            'assunto' => 'Teste de criação'
        ];

        $this->post('/api/contacts', $contactData)
            ->seeStatusCode(201)
            ->seeJson([
                'success' => true,
                'message' => 'Contato criado com sucesso'
            ])
            ->seeJsonStructure([
                'success',
                'message',
                'data' => [
                    'id',
                    'nome',
                    'telefone',
                    'endereco',
                    'assunto'
                ]
            ])
            ->seeJson([
                'nome' => 'Teste Silva'
            ]);
    }

    /**
     * Teste para criar contato com dados inválidos (nome faltando)
     */
    public function testCreateContactWithInvalidData()
    {
        $invalidData = [
            'telefone' => '(11) 1234-5678',
            'endereco' => 'Rua Teste, 123',
            'assunto' => 'Teste'
            // nome está faltando
        ];

        $this->post('/api/contacts', $invalidData)
            ->seeStatusCode(422); // Unprocessable Entity
    }

    /**
     * Teste para atualizar um contato existente
     */
    public function testUpdateExistingContact()
    {
        $updateData = [
            'nome' => 'João Silva Atualizado',
            'assunto' => 'Assunto atualizado'
        ];

        $this->put('/api/contacts/1', $updateData)
            ->seeStatusCode(200)
            ->seeJson([
                'success' => true,
                'message' => 'Contato atualizado com sucesso'
            ])
            ->seeJson([
                'nome' => 'João Silva Atualizado',
                'assunto' => 'Assunto atualizado'
            ]);
    }
/**
     * Teste para atualizar um contato não existente
     */
    public function testUpdateNonExistingContact()
    {
        $updateData = [
            'nome' => 'Não Existente'
        ];

        $this->put('/api/contacts/999', $updateData)
            ->seeStatusCode(404)
            ->seeJson([
                'success' => false,
                'message' => 'Contato não encontrado'
            ]);
    }

    /**
     * Teste para deletar um contato existente
     */
 public function testDeleteExistingContact()
    {
        $this->delete('/api/contacts/2')
            ->seeStatusCode(200)
            ->seeJson([
                'success' => true,
                'message' => 'Contato deletado com sucesso'
            ]);
    }

    /**
     * Teste para deletar um contato não existente
     */
    public function testDeleteNonExistingContact()
    {
        $this->delete('/api/contacts/999')
            ->seeStatusCode(404)
            ->seeJson([
                'success' => false,
                'message' => 'Contato não encontrado'
            ]);
    }

    /**
     * Teste de validação - campos vazios
     */
    public function testValidationEmptyFields()
    {
        $emptyData = [
            'nome' => '',
            'telefone' => '',
            'endereco' => '',
            'assunto' => ''
        ];

        $this->post('/api/contacts', $emptyData)
            ->seeStatusCode(422);
    }

    /**
     * Teste de validação - campos muito longos
     */
    public function testValidationMaxLength()
    {
        $longData = [
            'nome' => str_repeat('a', 101), // Mais que 100 caracteres
            'telefone' => '(11) 1234-5678',
            'endereco' => 'Endereço válido',
            'assunto' => 'Assunto válido'
        ];

        $this->post('/api/contacts', $longData)
            ->seeStatusCode(422);
    }
}