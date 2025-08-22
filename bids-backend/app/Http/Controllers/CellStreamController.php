<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Validator;
use App\Models\User;
use App\Models\Video;
use Carbon\Carbon;

class CellStreamController extends Controller
{
    
    public function upload(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'video' => 'required|file|mimes:mp4,mov,avi,webm|max:2048000', 
            'nome' => 'required|string|max:255',
        ]);

        if ($validator->fails()) {
            return response()->json(['errors' => $validator->errors()], 422);
        }

        $file = $request->file('video');
        $filename = time() . '_' . Str::random(10) . '.' . $file->getClientOriginalExtension();

        $path = $file->storeAs('', $filename, 'videos');

        $video = new Video();
        $video->nome = $request->input('nome');
        $video->user_id = auth()->id();
        $video->url = config('app.url') . "/storage/videos/" . $filename;
        $video->created_at = Carbon::now();
        $video->save();

        return response()->json(['message' => 'Video enviado com sucesso', 'video' => $video], 201);
    }

 
    public function transmissoesAtivas()
    {
       
        $cameras = \App\Models\Camera::whereNotNull('stream_url')
                    ->where('tipo', 'celular')
                    ->get();

        return response()->json($cameras);
    }
}
