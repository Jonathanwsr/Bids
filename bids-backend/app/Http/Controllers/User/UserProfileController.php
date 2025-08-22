<?php

namespace App\Http\Controllers\User;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class UserProfileController extends Controller
{
    public function update(Request $request)
    {
        $user = Auth::user();

        $validatedData = $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email,'.$user->id,
            'password' => 'nullable|string|min:6|confirmed',
            'role' => 'required|string',
            'id_assas' => 'nullable|string',
            'status' => 'nullable|string',
            'organizacao_id' => 'nullable|integer',
            'tipo' => 'nullable|string',
            
        ]);

        $user->name = $validatedData['name'];
        $user->email = $validatedData['email'];
        $user->role = $validatedData['role'];
        $user->id_assas = $validatedData['id_assas'] ?? $user->id_assas;
        $user->status = $validatedData['status'] ?? $user->status;
        $user->organizacao_id = $validatedData['organizacao_id'] ?? $user->organizacao_id;
        $user->tipo = $validatedData['tipo'] ?? $user->tipo;

        if (!empty($validatedData['password'])) {
            $user->password = Hash::make($validatedData['password']);
        }

        $user->save();

        return response()->json($user);
    }
}
