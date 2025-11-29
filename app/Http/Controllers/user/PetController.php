<?php


namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Pet;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use App\Models\VaccineReminder;



class PetController extends Controller
{
    // LISTA DE MASCOTAS + RECORDATORIOS DEL USUARIO
   public function index()
{
    $pets = Pet::where('user_id', Auth::id())
        ->latest()
        ->get();

    $reminders = VaccineReminder::where('user_id', Auth::id())
        ->with('pet')
        ->orderBy('date', 'asc')
        ->orderBy('time', 'asc')
        ->get();

    return view('user.pets.index', compact('pets', 'reminders'));
}


    public function create()
    {
        return view('user.pets.create');
    }

    // GUARDAR NUEVA MASCOTA
    public function store(Request $request)
    {
        $data = $request->validate([
            'nombre'            => 'required|string|max:255',
            'especie'           => 'required|string|max:255',
            'genero'            => 'nullable|in:macho,hembra',
            'raza'              => 'nullable|string|max:255',
            'fecha_nacimiento'  => 'required|date',
            'peso'              => 'nullable|numeric',
            'color'             => 'nullable|string|max:255',
            'notas'             => 'nullable|string',
            'image'             => 'nullable|image|max:2048',
        ]);

        $imageUrl = null;
        if ($request->hasFile('image')) {
            $path = $request->file('image')->store('pets', 'public');
            $imageUrl = 'storage/' . $path;
        }

        Pet::create([
            'user_id'   => Auth::id(),
            'name'      => $data['nombre'],
            'species'   => $data['especie'],
            'gender'    => $data['genero'] ?? null,
            'breed'     => $data['raza'] ?? null,
            'birth_date'=> $data['fecha_nacimiento'],
            'weight'    => $data['peso'] ?? null,
            'color'     => $data['color'] ?? null,
            'notes'     => $data['notas'] ?? null,
            'image_url' => $imageUrl,
        ]);

        return redirect()
            ->route('my-pets.index')
            ->with('success', 'Mascota registrada correctamente.');
    }

    public function edit(Pet $my_pet)
    {
        if ($my_pet->user_id !== Auth::id()) abort(403);

        return view('user.pets.edit', ['pet' => $my_pet]);
    }

    public function update(Request $request, Pet $my_pet)
    {
        if ($my_pet->user_id !== Auth::id()) abort(403);

        $data = $request->validate([
            'nombre'            => 'required|string|max:255',
            'especie'           => 'required|string|max:255',
            'genero'            => 'nullable|in:macho,hembra',
            'raza'              => 'nullable|string|max:255',
            'fecha_nacimiento'  => 'required|date',
            'peso'              => 'nullable|numeric',
            'color'             => 'nullable|string|max:255',
            'notas'             => 'nullable|string',
            'image'             => 'nullable|image|max:2048',
        ]);

        $imageUrl = $my_pet->image_url;

        if ($request->hasFile('image')) {
            if ($imageUrl && str_starts_with($imageUrl, 'storage/')) {
                Storage::disk('public')->delete(str_replace('storage/', '', $imageUrl));
            }

            $path = $request->file('image')->store('pets', 'public');
            $imageUrl = 'storage/' . $path;
        }

        $my_pet->update([
            'name'       => $data['nombre'],
            'species'    => $data['especie'],
            'gender'     => $data['genero'] ?? null,
            'breed'      => $data['raza'] ?? null,
            'birth_date' => $data['fecha_nacimiento'],
            'weight'     => $data['peso'] ?? null,
            'color'      => $data['color'] ?? null,
            'notes'      => $data['notas'] ?? null,
            'image_url'  => $imageUrl,
        ]);

        return redirect()
            ->route('my-pets.index')
            ->with('success', 'Mascota actualizada.');
    }

    public function destroy(Pet $my_pet)
    {
        if ($my_pet->user_id !== Auth::id()) abort(403);

        if ($my_pet->image_url && str_starts_with($my_pet->image_url, 'storage/')) {
            Storage::disk('public')->delete(str_replace('storage/', '', $my_pet->image_url));
        }

        $my_pet->delete();

        return back()->with('success', 'Mascota eliminada.');
    }
}
