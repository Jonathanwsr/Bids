<?php

namespace App\Http\Controllers;

use App\Models\VideoPrint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class VideoPrintController extends Controller
{
    /**
     * Lista todos os prints de vídeos
     */
    public function index()
    {
        return response()->json(
            VideoPrint::with('video')->get()
        );
    }

    /**
     * Cria um novo print
     */
    public function store(Request $request)
    {
        $request->validate([
            'video_id' => 'required|exists:videos,id',
            'user_id' => 'required|exists:users,id',
            'arquivo' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        // salva a imagem no storage
        $path = $request->file('arquivo')->store('video_prints', 'public');

        $print = VideoPrint::create([
            'video_id' => $request->video_id,
            'user_id'  => $request->user_id,
            'arquivo'  => $path,
        ]);

        return response()->json($print, 201);
    }

    /**
     * Mostra um print específico
     */
    public function show(VideoPrint $videoPrint)
    {
        return response()->json($videoPrint->load('video'));
    }

    /**
     * Atualiza um print
     */
    public function update(Request $request, VideoPrint $videoPrint)
    {
        $request->validate([
            'arquivo' => 'sometimes|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        if ($request->hasFile('arquivo')) {
            // remove o arquivo antigo se existir
            if ($videoPrint->arquivo && Storage::disk('public')->exists($videoPrint->arquivo)) {
                Storage::disk('public')->delete($videoPrint->arquivo);
            }

            $path = $request->file('arquivo')->store('video_prints', 'public');
            $videoPrint->arquivo = $path;
        }

        $videoPrint->save();

        return response()->json($videoPrint);
    }

    /**
     * Deleta um print
     */
    public function destroy(VideoPrint $videoPrint)
    {
        if ($videoPrint->arquivo && Storage::disk('public')->exists($videoPrint->arquivo)) {
            Storage::disk('public')->delete($videoPrint->arquivo);
        }

        $videoPrint->delete();

        return response()->json(null, 204);
    }
}
