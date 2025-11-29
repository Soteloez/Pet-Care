<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\VaccineReminder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VaccineReminderController extends Controller
{
    public function store(Request $request)
    {
        $data = $request->validate([
            'pet_id'       => 'required|exists:pets,id',
            'vaccine_name' => 'required|string|max:255',
            'date'         => 'required|date',
            'time'         => 'nullable',
            'notes'        => 'nullable|string'
        ]);

        VaccineReminder::create([
            'user_id'      => Auth::id(),
            'pet_id'       => $data['pet_id'],
            'vaccine_name' => $data['vaccine_name'],
            'date'         => $data['date'],
            'time'         => $data['time'],
            'notes'        => $data['notes'] ?? null,
            'status'       => 'pending',
        ]);

        return redirect()
            ->route('my-pets.index')
            ->with('success', 'Recordatorio de vacuna creado correctamente.');
    }

    public function complete(VaccineReminder $reminder)
    {
        if ($reminder->user_id !== Auth::id()) {
            abort(403);
        }

        $reminder->update(['status' => 'done']);

        return redirect()
            ->route('my-pets.index')
            ->with('success', 'Vacuna marcada como realizada.');
    }
}
