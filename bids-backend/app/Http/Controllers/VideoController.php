<?php

namespace App\Http\Controllers;

use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class VideoController extends Controller
{
    public function index()
    {
        return Video::with('camera')->where('user_id', Auth::id())->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'titulo' => 'nullable|string|max:255',
            'camera_id' => 'required|exists:cameras,id',
            'gravado_em' => 'nullable|date',
            'arquivo' => 'required|file|mimetypes:video/mp4,video/avi,video/quicktime',
        ]);

        $path = $request->file('arquivo')->store('videos', 'public');

        $video = Video::create([
            'titulo' => $data['titulo'] ?? null,
            'arquivo' => $path,
            'camera_id' => $data['camera_id'],
            'user_id' => Auth::id(),
            'gravado_em' => $data['gravado_em'] ?? now(),
        ]);

        return response()->json($video, 201);
    }

    public function show(Video $video)
    {
        $this->authorize('view', $video);
        return $video;
    }

    public function destroy(Video $video)
    {
        $this->authorize('delete', $video);

        Storage::disk('public')->delete($video->arquivo);
        $video->delete();

        return response()->json(['message' => 'Vídeo deletado']);
    }



     public function videosPorCamera($cameraId)
{
    $videos = Video::where('camera_id', $cameraId)
        ->where('user_id', Auth::id())
        ->get();

    return response()->json($videos);
}


}
