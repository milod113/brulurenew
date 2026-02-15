<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Service;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;

class UserController extends Controller
{
    public function index(Request $request)
    {
        $query = $request->input('search');
        $users = User::when($query, function ($queryBuilder) use ($query) {
            return $queryBuilder->where('name', 'LIKE', "%{$query}%")
                                 ->orWhere('email', 'LIKE', "%{$query}%");
        })->paginate(10);

        return view('admin.users.index', compact('users'));
    }

    public function indexx()
{
    // Charger la relation 'service' pour chaque utilisateur
    $users = User::with('service')->paginate(10);
    return view('admin.users.indexx', compact('users'));
}






    public function create()
    {
        $services = Service::all();
        return view('admin.users.create', compact('services'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'username' => 'required|string|unique:users', // ✅ validate username
            'password' => 'required|min:6|confirmed',
            'service_id' => 'required|exists:services,id',
            'role' => 'required|in:doctor,user,pharmacy,secretaire' // Validate role
        ]);

        User::create([
            'name' => $request->name,
            'username' => $request->username, // ✅ save username
            'password' => Hash::make($request->password),
            'id_service' => $request->service_id,
            'role' => $request->role // Save role
        ]);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }



    public function show(User $user)
    {
        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        return view('admin.users.edit', compact('user'));
    }


    public function update(Request $request, User $user)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => "required|string|email|unique:users,email,{$user->id}",
            'password' => ['nullable', 'confirmed', Password::defaults()],
        ]);

        if ($request->filled('password')) {
            $validated['password'] = Hash::make($validated['password']);
        } else {
            unset($validated['password']);
        }

        $user->update($validated);

        return redirect()->route('users.index')->with('success', 'Utilisateur mis à jour avec succès.');
    }

    public function destroy(User $user)
    {
        $user->delete();
        return redirect()->route('users.index')->with('success', 'Utilisateur supprimé.');
    }
}
