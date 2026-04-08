<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class RegisterController extends Controller
{
    public function showRegistrationForm()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'role' => ['required', 'in:student,teacher,admin'],
            'school' => ['nullable', 'string', 'max:255'],
        ]);

        // Si le rôle est administrateur d'école, le compte nécessite une validation
        $status = $request->role === 'admin' ? 'pending' : 'active';

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'school' => $request->role === 'admin' ? null : $request->school,
            'status' => $status,
        ]);

        if ($status === 'pending') {
            return redirect()->route('login')->withErrors(['email' => 'Votre compte admin a été créé et est en attente de validation.']);
        }

        Auth::login($user);

        // Redirection en fonction du rôle
        switch ($user->role) {
            case 'admin':
                return redirect()->route('admin.dashboard');
            case 'teacher':
                return redirect()->route('teacher.dashboard');
            case 'student':
            default:
                return redirect()->route('student.dashboard');
        }
    }
}
