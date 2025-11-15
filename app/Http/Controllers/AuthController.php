<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Mostrar formulario de registro
    public function showRegisterForm()
    {
        return view('auth.register');
    }

    // Registrar usuario
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|min:6',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ]);

        return redirect()->route('login')->with('success', 'Usuario registrado correctamente');
    }

    // Mostrar formulario de login
    public function showLoginForm()
    {
        return view('auth.login');
    }

public function login(Request $request)
{
    $email = trim($request->email);   // ← AQUÍ EL FIX
    $password = $request->password;

    $user = User::where('email', $email)->first();

    if (!$user) {
        return back()->withErrors([
            'email' => 'Ese email no existe.',
        ]);
    }

    if (!\Illuminate\Support\Facades\Hash::check($password, $user->password)) {
        return back()->withErrors([
            'password' => 'Contraseña incorrecta.',
        ]);
    }

    Auth::login($user);
    return redirect()->route('home');
}



    // Cerrar sesión
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
