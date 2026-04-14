<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    // Muestra el formulario de login
    public function showLogin()
    {
        return view('auth.login'); // Ajusta la ruta de tu vista
    }

    // Procesa el login
    public function login(Request $request)
    {
        // Validar los datos del formulario
        $credentials = $request->validate([
            'email' => 'required|email',      // campo 'email' en el formulario
            'password' => 'required|string',  // campo 'password' en el formulario
        ]);

        // Buscar el usuario por su correo (campo 'correo' en la BD)
        $user = \App\Models\Usuario::where('correo', $credentials['email'])->first();

        // Verificar si existe y si la contraseña (en SHA256) es correcta
        if (!$user || hash('sha256', $credentials['password']) !== $user->contrasena) {
            return back()->withErrors([
                'email' => 'Las credenciales no coinciden con nuestros registros.',
            ])->onlyInput('email');
        }

        // Iniciar sesión manualmente (porque usamos campos personalizados)
        Auth::login($user, $request->boolean('remember'));

        // Regenerar sesión para seguridad
        $request->session()->regenerate();

        // Redirigir al dashboard
        return redirect()->intended('/dashboard');
    }

    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect('/');
    }
}