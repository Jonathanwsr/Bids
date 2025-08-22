<?php

namespace App\Http\Controllers;

use App\Models\Camera;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CameraController extends Controller
{
    public function index()
    {
        return Camera::where('user_id', Auth::id())->get();
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'nome' => 'required|string|max:255',
            'ip_stream' => 'required|ip',
            'localizacao' => 'nullable|string|max:255',
            'usuario' => 'nullable|string',
            'senha' => 'nullable|string',
        ]);

        $data['user_id'] = Auth::id();

        return Camera::create($data);
    }

    public function show(Camera $camera)
    {
        $this->authorize('view', $camera);
        return $camera;
    }

    public function update(Request $request, Camera $camera)
    {
        $this->authorize('update', $camera);

        $data = $request->validate([
            'nome' => 'sometimes|string',
            'ip_stream' => 'sometimes|ip',
            'localizacao' => 'nullable|string',
        ]);

        $camera->update($data);

        return $camera;
    }

    public function destroy(Camera $camera)
    {
        $this->authorize('delete', $camera);
        $camera->delete();

        return response()->json(['message' => 'Câmera removida']);
    }
}
