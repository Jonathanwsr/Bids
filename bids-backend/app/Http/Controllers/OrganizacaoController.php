<?php

namespace App\Http\Controllers;

use App\Services\OrganizacaoService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class OrganizacaoController extends Controller
{
    protected $service;

    public function __construct(OrganizacaoService $service)
    {
        $this->service = $service;
    }

    public function index()
    {
        return response()->json($this->service->listAll());
    }

    public function store(Request $request)
    {
        $request->validate([
            'nome' => 'required|string',
            'descricao' => 'nullable|string',
        ]);

        $org = $this->service->create($request->all());
        return response()->json($org, 201);
    }

    public function update(Request $request, $id)
    {
        $data = $request->all();

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto');
        }

        $org = $this->service->update($id, $data);
        return response()->json($org);
    }

    public function destroy($id)
    {
        $this->service->delete($id);
        return response()->json(['message' => 'Organização removida']);
    }

    public function show($id)
    {
        $org = $this->service->findById($id);
        return response()->json($org);
    }

    public function listarMidias(Request $request)
    {
        $midias = $this->service->listMidias($request->user()->id);
        return response()->json($midias);
    }

    public function adicionarMidia(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:jpeg,png,jpg,mp4',
        ]);

        $novaMidia = $this->service->addMidia($request->user()->id, $request->file('file'));
        return response()->json($novaMidia, 201);
    }

    public function search(Request $request)
    {
        $term = $request->query('q');
        $result = $this->service->searchByName($term);
        return response()->json($result);
    }

    public function addCollaborator(Request $request, $orgId)
    {
        $request->validate([
            'email' => 'required|email|exists:users,email'
        ]);

        try {
            $user = $this->service->addCollaborator($orgId, $request->email);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return response()->json(['error' => 'Usuário não encontrado'], 404);
        }

        return response()->json(['message' => 'Colaborador adicionado com sucesso', 'user' => $user]);
    }

    public function listarColaboradores($orgId)
    {
        $colaboradores = $this->service->listCollaborators($orgId);
        return response()->json($colaboradores);
    }

    // ✅ NOVOS MÉTODOS DE MEMBROS

    public function listarMembros(Request $request)
    {
        $user = $request->user();
        $membros = $this->service->listMembers($request, $user);
        return response()->json($membros);
    }

    public function adicionarMembro(Request $request, $orgId)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $result = $this->service->addMember($orgId, $request->user_id);
        return response()->json($result);
    }

    public function removerMembro($orgId, $userId)
    {
        $result = $this->service->removeMember($orgId, $userId);
        return response()->json($result);
    }
}
