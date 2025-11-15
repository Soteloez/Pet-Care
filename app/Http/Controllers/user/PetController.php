<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;

class PetController extends Controller
{
    public function index()
    {
        $pets = Pet::where('user_id', Auth::id())->paginate(10);

        return view('user.pets.index', compact('pets'));
    }

    public function create()
    {
        return view('user.pets.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'species'    => 'required|string|max:255',
            'breed'      => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'image'      => 'nullable|image|max:2048',
        ]);

        $data['user_id'] = Auth::id(); // 🔥 dueño real

        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $data['image_url'] = 'storage/' . $path;
        }

        Pet::create($data);

        return redirect()->route('my-pets.index')->with('success', 'Mascota registrada correctamente.');
    }

    public function edit(Pet $my_pet)
    {
        // 🔥 evitar que un usuario edite mascotas de otro
        if ($my_pet->user_id !== Auth::id()) {
            abort(403);
        }

        return view('user.pets.edit', ['pet' => $my_pet]);
    }

    public function update(Request $request, Pet $my_pet)
    {
        if ($my_pet->user_id !== Auth::id()) {
            abort(403);
        }

        $data = $request->validate([
            'name'       => 'required|string|max:255',
            'species'    => 'required|string|max:255',
            'breed'      => 'nullable|string|max:255',
            'birth_date' => 'required|date',
            'image'      => 'nullable|image|max:2048',
        ]);

        if ($request->hasFile('image')) {

            if ($my_pet->image_url && str_starts_with($my_pet->image_url, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $my_pet->image_url));
            }

            $path = $request->file('image')->store('pets', 'public');
            $data['image_url'] = 'storage/' . $path;
        }

        $my_pet->update($data);

        return redirect()->route('my-pets.index')->with('success', 'Mascota actualizada.');
    }

    public function destroy(Pet $my_pet)
    {
        if ($my_pet->user_id !== Auth::id()) {
            abort(403);
        }

        if ($my_pet->image_url && str_starts_with($my_pet->image_url, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $my_pet->image_url));
        }

        $my_pet->delete();

        return back()->with('success', 'Mascota eliminada.');
    }
}
