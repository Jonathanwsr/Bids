<?php

namespace App\Services;

use App\Models\Stream;
use Illuminate\Support\Str;
use Illuminate\Support\Carbon;

class StreamService
{
    public function iniciarStream(array $data, int $userId): Stream
    {
        $nomeSala = $data['slug'] ?? Str::slug($data['titulo'] ?? 'sala') . '-' . Str::random(6);

        return Stream::create([
            'nome_sala' => $nomeSala,
            'user_id' => $userId,
            'titulo' => $data['titulo'] ?? null,
            'organizacao_id' => $data['organizacao_id'] ?? null,
            'started_at' => Carbon::now(),
            'recording_url' => null,
            'aprovada' => false,
            'em_destaque' => $data['em_destaque'] ?? false,
            'senha' => $data['senha'] ?? null,
            'privada' => $data['privada'] ?? false,
            'gravacao_ativa' => $data['gravacao_ativa'] ?? false,
            'maximo_participantes' => $data['maximo_participantes'] ?? null,
        ]);
    }

    public function encerrarStream(Stream $stream, ?string $recordingUrl = null): Stream
    {
        $stream->ended_at = Carbon::now();
        if ($recordingUrl) {
            $stream->recording_url = $recordingUrl;
        }
        $stream->save();
        return $stream;
    }

    public function gerarUrlAcesso(Stream $stream): string
    {
        
        $baseUrl = 'https://meet.jit.si';
        return "{$baseUrl}/{$stream->nome_sala}";
    }
}
