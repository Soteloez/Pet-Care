<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;

class ProfileController extends Controller
{
   public function show()
{
    $user = Auth::user();

    return view('profile', [
        'user' => $user,
        'petsCount' => 0,
        'favoritesCount' => 0,
        'ordersCount' => 0,
        'vaccinesCount' => 0,
    ]);
}

public function edit()
{
    return view('profile-edit', ['user' => Auth::user()]);
}
public function update(Request $request)
{
    $user = User::findOrFail(Auth::id());

    $request->validate([
        'name'  => 'required|string|max:255',
        'email' => 'required|email|max:255|unique:users,email,' . $user->id,
    ]);

    try {
        // Asignación manual (seguro)
        $user->name  = $request->name;
        $user->email = $request->email;

        // Guardar sin intentar hashear nada
        $user->save();

        return redirect()->route('profile')->with('success', 'Perfil actualizado correctamente.');

    } catch (\Throwable $e) {

       

        return back()->withErrors([
            'general' => 'Error al guardar: ' . $e->getMessage(),
        ]);
    }
}
}