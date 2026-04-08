<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\{User, Level};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

/**
 * CRUD des utilisateurs (Admin uniquement).
 */
class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = User::with('level')->withTrashed();

        // Filtres
        if ($request->filled('role'))   $query->where('role', $request->role);
        if ($request->filled('status')) $query->where('status', $request->status);
        if ($request->filled('search')) {
            $q = $request->search;
            $query->where(fn($q2) => $q2->where('name', 'like', "%$q%")
                                        ->orWhere('email', 'like', "%$q%"));
        }

        $users  = $query->latest()->paginate(20)->withQueryString();
        $levels = Level::orderBy('order')->get();

        return view('admin.users.index', compact('users', 'levels'));
    }

    public function create()
    {
        return view('admin.users.create', ['levels' => Level::all()]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'email', 'unique:users'],
            'password'   => ['required', 'min:8', 'confirmed'],
            'role'       => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'level_id'   => ['nullable', 'exists:levels,id'],
            'school'     => ['nullable', 'string', 'max:200'],
        ]);

        $data['password'] = Hash::make($data['password']);
        User::create($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur créé avec succès.');
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', [
            'user'   => $user,
            'levels' => Level::all(),
        ]);
    }

    public function update(Request $request, User $user)
    {
        $data = $request->validate([
            'name'       => ['required', 'string', 'max:100'],
            'first_name' => ['nullable', 'string', 'max:100'],
            'email'      => ['required', 'email', Rule::unique('users')->ignore($user->id)],
            'role'       => ['required', Rule::in(['admin', 'teacher', 'student'])],
            'status'     => ['required', Rule::in(['active', 'suspended', 'pending'])],
            'level_id'   => ['nullable', 'exists:levels,id'],
            'school'     => ['nullable', 'string', 'max:200'],
        ]);

        if ($request->filled('password')) {
            $request->validate(['password' => ['min:8', 'confirmed']]);
            $data['password'] = Hash::make($request->password);
        }

        $user->update($data);

        return redirect()->route('admin.users.index')
            ->with('success', 'Utilisateur mis à jour.');
    }

    /** Suspension logique (soft delete) */
    public function destroy(User $user)
    {
        $user->update(['status' => 'suspended']);
        $user->delete();
        return back()->with('success', 'Utilisateur suspendu.');
    }

    /** Restauration du compte */
    public function restore(int $id)
    {
        $user = User::withTrashed()->findOrFail($id);
        $user->restore();
        $user->update(['status' => 'active']);
        return back()->with('success', 'Compte réactivé.');
    }
}
