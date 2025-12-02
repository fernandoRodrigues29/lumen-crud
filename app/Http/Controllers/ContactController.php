<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ContactController extends Controller
{
    private $contacts;
    private $nextId = 4;

    public function __construct()
    {
        // Dados mockados iniciais
        $this->contacts = [
            [
                'id' => 1,
                'nome' => 'João Silva',
                'telefone' => '(11) 9999-8888',
                'endereco' => 'Rua A, 123 - São Paulo, SP',
                'assunto' => 'Consulta técnica'
            ],
            [
                'id' => 2,
                'nome' => 'Maria Santos',
                'telefone' => '(21) 7777-6666',
                'endereco' => 'Av. B, 456 - Rio de Janeiro, RJ',
                'assunto' => 'Orçamento'
            ],
            [
                'id' => 3,
                'nome' => 'Pedro Oliveira',
                'telefone' => '(31) 5555-4444',
                'endereco' => 'Praça C, 789 - Belo Horizonte, MG',
                'assunto' => 'Suporte'
            ]
        ];
    }

    /**
     * Listar todos os contatos
     */
    public function index()
    {
        return response()->json([
            'success' => true,
            'data' => $this->contacts
        ]);
    }

    /**
     * Buscar contato por ID
     */
    public function show($id)
    {
        $contact = $this->findContactById($id);
        
        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Contato não encontrado'
            ], 404);
        }

        return response()->json([
            'success' => true,
            'data' => $contact
        ]);
    }

    /**
     * Criar novo contato
     */
    public function store(Request $request)
    {
        // Validação simples
        $this->validate($request, [
            'nome' => 'required|string|max:100',
            'telefone' => 'required|string|max:20',
            'endereco' => 'required|string|max:200',
            'assunto' => 'required|string|max:100'
        ]);

        $newContact = [
            'id' => $this->nextId++,
            'nome' => $request->input('nome'),
            'telefone' => $request->input('telefone'),
            'endereco' => $request->input('endereco'),
            'assunto' => $request->input('assunto')
        ];

        $this->contacts[] = $newContact;

        return response()->json([
            'success' => true,
            'message' => 'Contato criado com sucesso',
            'data' => $newContact
        ], 201);
    }

    /**
     * Atualizar contato
     */
    public function update(Request $request, $id)
    {
        $contact = $this->findContactById($id);
        
        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Contato não encontrado'
            ], 404);
        }

        // Validação
        $this->validate($request, [
            'nome' => 'sometimes|string|max:100',
            'telefone' => 'sometimes|string|max:20',
            'endereco' => 'sometimes|string|max:200',
            'assunto' => 'sometimes|string|max:100'
        ]);

        // Atualizar contato no array
        foreach ($this->contacts as &$c) {
            if ($c['id'] == $id) {
                $c['nome'] = $request->input('nome', $c['nome']);
                $c['telefone'] = $request->input('telefone', $c['telefone']);
                $c['endereco'] = $request->input('endereco', $c['endereco']);
                $c['assunto'] = $request->input('assunto', $c['assunto']);
                break;
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Contato atualizado com sucesso',
            'data' => $this->findContactById($id)
        ]);
    }

    /**
     * Deletar contato
     */
    public function destroy($id)
    {
        $contact = $this->findContactById($id);
        
        if (!$contact) {
            return response()->json([
                'success' => false,
                'message' => 'Contato não encontrado'
            ], 404);
        }

        // Remover contato do array
        $this->contacts = array_filter($this->contacts, function($contact) use ($id) {
            return $contact['id'] != $id;
        });

        // Reindexar array
        $this->contacts = array_values($this->contacts);

        return response()->json([
            'success' => true,
            'message' => 'Contato deletado com sucesso'
        ]);
    }

    /**
     * Método auxiliar para encontrar contato por ID
     */
    private function findContactById($id)
    {
        foreach ($this->contacts as $contact) {
            if ($contact['id'] == $id) {
                return $contact;
            }
        }
        return null;
    }
}