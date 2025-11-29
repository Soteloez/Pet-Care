<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Pet;
use App\Models\Order;
use App\Models\Favorite;
use App\Models\VaccineReminder;

class ProfileController extends Controller
{
    public function show()
    {
        $user = Auth::user();

        // Contadores
        $petsCount = Pet::where('user_id', $user->id)->count();
        $favoritesCount = Favorite::where('user_id', $user->id)->count();
        $ordersCount = Order::where('user_id', $user->id)->count();
        $pendingVaccinesCount = VaccineReminder::where('user_id', $user->id)
            ->where('status', 'pending')
            ->count();

        // Ajusta "total_amount" al nombre real de tu campo total en la tabla orders
        $totalSpent = Order::where('user_id', $user->id)->sum('total_amount');

        $completedOrdersCount = Order::where('user_id', $user->id)
            ->where('status', 'delivered')
            ->count();

        return view('profile', [
            'user'                 => $user,
            'petsCount'            => $petsCount,
            'favoritesCount'       => $favoritesCount,
            'ordersCount'          => $ordersCount,
            'pendingVaccinesCount' => $pendingVaccinesCount,
            'totalSpent'           => $totalSpent,
            'completedOrdersCount' => $completedOrdersCount,
        ]);
    }

    public function edit()
    {
        $user = Auth::user();

        // 👈 ESTA LÍNEA ES LA QUE GENERA EL ERROR SI NO EXISTE LA VISTA
        return view('profile_edit', compact('user'));
    }

    public function update(Request $request)
    {
        $user = Auth::user();

        $data = $request->validate([
            'name'  => 'required|string|max:255',
            'email' => 'required|email|max:255',
        ]);

        $user->name  = $data['name'];
        $user->email = $data['email'];
        $user->save();

        return redirect()
            ->route('profile')
            ->with('status', 'Perfil actualizado correctamente.');
    }
}
