<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::with('user')->latest()->paginate(10);
        return view('admin.pets.index', compact('pets'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.pets.create', compact('users'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
    'user_id'           => 'required|exists:users,id',
    'nombre'            => 'required|string|max:255',
    'especie'           => 'required|string|max:255',
    'genero'            => 'nullable|string|max:255',
    'raza'              => 'nullable|string|max:255',
    'fecha_nacimiento'  => 'required|date',
    'peso'              => 'nullable|numeric',
    'color'             => 'nullable|string|max:255',
    'notas'             => 'nullable|string',
    'image'             => 'nullable|image|max:2048',
]);


        if ($request->hasFile('image')) {
    $path = $request->file('image')->store('pets', 'public');
    $data['image_url'] = 'storage/' . $path;
}


        Pet::create($data);

        return redirect()->route('admin.pets.index')
            ->with('success', 'Mascota registrada correctamente.');
    }

    public function edit(Pet $pet)
    {
        $users = User::all();
        return view('admin.pets.edit', compact('pet', 'users'));
    }

    public function update(Request $request, Pet $pet)
    {
        $data = $request->validate([
            'user_id'    => 'required|exists:users,id',
            'name'       => 'required|string|max:255',
            'species'    => 'required|string|max:255',
            'breed'      => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'image'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {

            if ($pet->image_url && str_starts_with($pet->image_url, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $pet->image_url));
            }

            $path = $request->file('image')->store('pets', 'public');
            $data['image_url'] = 'storage/' . $path;
        }

        $pet->update($data);

        return redirect()->route('admin.pets.index')
            ->with('success', 'Mascota actualizada correctamente.');
    }

    public function destroy(Pet $pet)
    {
        if ($pet->image_url && str_starts_with($pet->image_url, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $pet->image_url));
        }

        $pet->delete();

        return redirect()->route('admin.pets.index')
            ->with('success', 'Mascota eliminada.');
    }
}
