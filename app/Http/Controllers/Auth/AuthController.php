<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
//  public function login(Request $request)
// {
//     // Validamos solo el usuario
//     $credentials = $request->validate([
//         'usuario' => ['required', 'string'],
//     ]);

//     // Buscamos el usuario en la BD
//     $user = \App\Models\Usuario::where('usuario', $credentials['usuario'])->first();

//     if ($user) {
//         // Forzamos el login sin verificar contraseña
//         \Illuminate\Support\Facades\Auth::login($user);

//         // Regeneramos sesión y redirigimos
//         $request->session()->regenerate();
//         return redirect()->intended('/dashboard');
//     }

//     return back()->withErrors([
//         'usuario' => 'Usuario no encontrado',
//     ]);
// }

public function login(Request $request)
{
    $credentials = $request->validate([
        'usuario' => ['required', 'string'],
        'password' => ['required'],
    ]);

    $user = \App\Models\Usuario::where('usuario', $credentials['usuario'])->first();

    if ($user && $user->password === $credentials['password']) {
        Auth::login($user);
        $request->session()->regenerate();
        // return redirect()->route('dashboard');
        return inertia('Dashboard');
    }

    return back()->withErrors([
        'usuario' => 'Credenciales incorrectas',
    ]);
}
}
