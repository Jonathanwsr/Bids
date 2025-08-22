<?php

namespace App\Services;

use App\Models\Organizacao;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Database\Eloquent\ModelNotFoundException;

class OrganizacaoService
{
    public function listAll()
    {
        return Organizacao::all();
    }

    public function findById(int $id): Organizacao
    {
        return Organizacao::findOrFail($id);
    }

    public function create(array $data): Organizacao
    {
        return Organizacao::create($data);
    }

    public function update(int $id, array $data): Organizacao
    {
        $org = $this->findById($id);

        if (isset($data['foto']) && $data['foto'] instanceof \Illuminate\Http\UploadedFile) {
            $path = $data['foto']->store('organizacoes', 'public');
            $data['foto'] = asset("storage/{$path}");
        }

        $org->update($data);
        return $org;
    }

    public function delete(int $id): void
    {
        $org = $this->findById($id);
        $org->delete();
    }

    public function listMidias(int $organizadorId): array
    {
        $org = Organizacao::where('id_organizador', $organizadorId)->firstOrFail();
        return $org->midias ?? [];
    }

    public function addMidia(int $organizadorId, \Illuminate\Http\UploadedFile $file)
    {
        $org = Organizacao::where('id_organizador', $organizadorId)->firstOrFail();

        $path = $file->store('public/midias');
        $url = Storage::url($path);
        $ext = $file->getClientOriginalExtension();

        $novaMidia = [
            'id' => Str::uuid()->toString(),
            'type' => in_array($ext, ['mp4']) ? 'video' : 'image',
            'url' => asset($url),
        ];

        $midias = $org->midias ?? [];
        $midias[] = $novaMidia;
        $org->midias = $midias;
        $org->save();

        return $novaMidia;
    }

    public function searchByName(string $nome)
    {
        return Organizacao::where('nome', 'like', "%{$nome}%")->get();
    }

    public function addCollaborator(int $organizacaoId, string $email)
    {
        $org = $this->findById($organizacaoId);
        $user = User::where('email', $email)->first();

        if (!$user) {
            throw new ModelNotFoundException("Usuário não encontrado.");
        }

        $colaboradores = $org->colaboradores_id ?? [];

        if (!in_array($user->id, $colaboradores)) {
            $colaboradores[] = $user->id;
            $org->colaboradores_id = $colaboradores;
            $org->save();
        }

        return $user;
    }

    public function listCollaborators(int $organizacaoId)
    {
        $org = $this->findById($organizacaoId);
        $colaboradoresIds = $org->colaboradores_id ?? [];

        return User::whereIn('id', $colaboradoresIds)->get();
    }

    /**
     * Lista membros de todas as organizações que o organizador atual gerencia,
     * com filtros de paginação, data e ordem alfabética.
     */
    public function listMembers(Request $request, User $organizador)
    {
        $organizacoesIds = $organizador->organizacoes->pluck('id');

        $query = User::whereHas('organizacoes', function ($q) use ($organizacoesIds) {
            $q->whereIn('organizacao_id', $organizacoesIds);
        });

        if ($request->filled('order')) {
            $query->orderBy('name', $request->order);
        }

        if ($request->filled('since')) {
            $query->where('created_at', '>=', $request->since);
        }

        return $query->paginate($request->get('per_page', 10));
    }

    
    public function addMember(int $organizacaoId, int $userId)
    {
        $organizacao = $this->findById($organizacaoId);
        $organizacao->membros()->syncWithoutDetaching([$userId]);

        return [
            'message' => 'Membro adicionado com sucesso.'
        ];
    }

   
    public function removeMember(int $organizacaoId, int $userId)
    {
        $organizacao = $this->findById($organizacaoId);
        $organizacao->membros()->detach($userId);

        return [
            'message' => 'Membro removido com sucesso.'
        ];
    }
}
