<?php

namespace App\Http\Controllers;

use App\Models\Clients;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class ClientsController extends Controller
{
    public function index()
    {
        $clients = Clients::with('address')->get();

        if ($clients->count() > 0) {
            return response()->json([
                'message' => true,
                'data' => $clients
            ], 200);
        }

        return response()->json([
            'message' => false,
            'data' => 'Nenhum cliente cadastrado!'
        ], 400);
    }
    public function store(Request $request)
    {
        $messages = ['required' => 'O atributo :attribute é obrigatório.',
            'string' => 'O campo :attribute deve ser uma string.',
            'unique' => 'Este CNPJ já está cadastrado.'];
        $validator = Validator::make($request->all(), [
            'nome' => 'required|string|max:255',
            'email' => 'sometimes|required|email',
            'cnpj' => 'required|string|unique:clients,cnpj',
            'observacao' => 'nullable|string',
            'valor_contrato' => 'required|numeric',
            'endereco.logradouro' => 'required|string',
            'endereco.numero' => 'required|string',
            'endereco.cep' => 'required|string',
            'endereco.complemento' => 'nullable|string',
            'endereco.bairro' => 'required|string',
            'endereco.cidade' => 'required|string',
        ], $messages);

        if ($validator->fails()) {
            return response()->json([
                'success' => false,
                'message' => 'Campos obrigatórios faltando ou inválidos',
                'errors' => $validator->errors()
            ], 422);
        }
        $validated = $validator->validated();
        $client = Clients::create([
            'nome' => $validated['nome'],
            'email' => $validated['email'],
            'cnpj' => $validated['cnpj'],
            'observacao' => $validated['observacao'] ?? null,
            'valor_contrato' => $validated['valor_contrato'],
        ]);

        $client->address()->create($validated['endereco']);
        return response()->json([
            'success' => true,
            'message' => 'Cliente cadastrado com sucesso!',
            'data' => $client->load('address')
        ], 201);
    }
}
