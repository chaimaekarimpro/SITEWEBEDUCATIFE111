<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Level;

class ProfileController extends Controller
{
    public function show()
    {
        $user   = auth()->user();
        $levels = Level::orderBy('order')->get();
        return view('student.profile', compact('user', 'levels'));
    }

    public function update(Request $request)
    {
        $user = auth()->user();

        $validated = $request->validate([
            'first_name' => ['required', 'string', 'max:100'],
            'name'       => ['required', 'string', 'max:100'],
            'phone'      => ['nullable', 'string', 'max:30'],
            'level_id'   => ['nullable', 'exists:levels,id'],
        ]);

        $user->update($validated);

        return redirect()->route('student.profile')
                         ->with('success', 'Profil mis à jour avec succès !');
    }
}
