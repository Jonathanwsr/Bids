<?php


namespace App\Http\Controllers;

use App\Models\Camera;
use App\Models\Favorito;
use App\Models\User;
use App\Models\Video;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class FavoritoController extends Controller
{



public function store(Request $request)
{
    $data = $request->validate([
        'video_id' => 'required|exists:videos,id',
    ]);

    $favorito = Favorito::firstOrCreate([
        'user_id' => Auth::id(),
        'video_id' => $data['video_id'],
    ]);

    return response()->json($favorito);
}

public function destroy($videoId)
{
    Favorito::where('user_id', Auth::id())
        ->where('video_id', $videoId)
        ->delete();

    return response()->json(['message' => 'Removido dos favoritos']);
}

public function index()
{
    return Favorito::with('video')
        ->where('user_id', Auth::id())
        ->get();
}
}