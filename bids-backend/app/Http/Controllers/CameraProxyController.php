<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Storage;
use App\Models\Video;
use Illuminate\Support\Facades\Auth;

class CameraProxyController extends Controller
{
    public function stream(Request $request, $ip)
    {
        $usuario = $request->query('user');
        $senha = $request->query('pass');

        $url = "http://$ip/stream";

        $response = Http::withBasicAuth($usuario, $senha)->get($url);

        if ($response->failed()) {
            return response()->json(['error' => 'Não foi possível acessar a câmera'], 403);
        }

        return response($response->body(), 200)
            ->header('Content-Type', $response->header('Content-Type'));
    }

  
    public function upload(Request $request)
    {
        $request->validate([
            'video' => 'required|file|mimetypes:video/mp4,video/quicktime|max:51200',
        ]);

        $path = $request->file('video')->store('videos', 'public');

        $video = Video::create([
            'filename' => $path,
            'user_id' => Auth::id(),
        ]);

        return response()->json([
            'message' => 'Vídeo enviado com sucesso',
            'video' => $video,
            'url' => Storage::url($path),
        ]);
    }

 
    public function list()
    {
        $videos = Video::where('user_id', Auth::id())->latest()->get();

        return response()->json($videos);
    }
}
