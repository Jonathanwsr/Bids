<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stream;
use App\Services\StreamService;
use Illuminate\Support\Facades\Auth;

class StreamController extends Controller
{
    protected $streamService;

    public function __construct(StreamService $streamService)
    {
        $this->streamService = $streamService;
    }

    public function start(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'organizacao_id' => 'nullable|exists:organizacaos,id',
            'privada' => 'nullable|boolean',
            'senha' => 'nullable|string|max:255',
            'maximo_participantes' => 'nullable|integer|min:1',
            'gravacao_ativa' => 'nullable|boolean',
            'em_destaque' => 'nullable|boolean',
            'slug' => 'nullable|string|max:255|unique:streams,nome_sala',
        ]);

        $userId = Auth::id();
        $stream = $this->streamService->iniciarStream($data, $userId);

        return response()->json([
            'message' => 'Transmissão iniciada com sucesso',
            'stream' => $stream,
            'url' => $this->streamService->gerarUrlAcesso($stream),
        ]);
    }

    public function stop(Request $request, $id)
    {
        $stream = Stream::findOrFail($id);

        if ($stream->user_id !== Auth::id()) {
            return response()->json(['error' => 'Não autorizado.'], 403);
        }

        $gravacaoUrl = $request->input('recording_url');
        $stream = $this->streamService->encerrarStream($stream, $gravacaoUrl);

        return response()->json([
            'message' => 'Transmissão encerrada com sucesso',
            'stream' => $stream,
        ]);
    }
}
