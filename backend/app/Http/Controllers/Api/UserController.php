<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function show(Request $request)
    {
        return $request->user();
    }

    public function updatePerfil(Request $request)
    {
        $validated = $request->validate([
            'name'  => 'required|string|min:3',
            'email' => 'required|email|unique:users,email,' . $request->user()->id,
        ]);

        $request->user()->update($validated);
        return response()->json($request->user());
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'password_actual' => 'required',
            'password_nuevo'  => 'required|min:6|confirmed',
        ]);

        if (!Hash::check($request->password_actual, $request->user()->password)) {
            return response()->json(['message' => 'La contraseña actual no es correcta'], 422);
        }

        $request->user()->update([
            'password' => Hash::make($request->password_nuevo),
        ]);

        return response()->json(['message' => 'Contraseña actualizada correctamente']);
    }
}
