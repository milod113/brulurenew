<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Service;
use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    public function index()
    {
        $title = "users";
        $users  = User::with('roles')->get();
        $roles = Role::get();
        return view('users', compact('title', 'users', 'roles'));
    }

    public function create()
    {
        $services = Service::all();
        $roles = Role::all();
        return view('admin.users.create', compact('services', 'roles'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'username' => 'required|string|unique:users',
            'role' => 'required',
            'password' => 'required|min:6|confirmed',
            'avatar' => 'nullable|file|image|mimes:jpg,jpeg,gif,png',
            'service_id' => 'required|exists:service,id_service'
        ]);

        $imageName = null;
        if ($request->hasFile('avatar')) {
            $imageName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('storage/users'), $imageName);
        }

        $user = User::create([
            'name' => $request->name,
            'username' => $request->username,
            'password' => Hash::make($request->password),
            'avatar' => $imageName,
            'id_service' => $request->service_id
        ]);

        $user->assignRole($request->role);

        return redirect()->route('users.index')->with('success', 'Utilisateur créé avec succès.');
    }

    public function profile()
    {
        $title = "profile";
        $roles = Role::all();
        return view('profile', compact('title', 'roles'));
    }

    public function updateProfile(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'avatar' => 'nullable|file|image|mimes:jpg,jpeg,gif,png',
        ]);

        $imageName = auth()->user()->avatar;
        if ($request->hasFile('avatar')) {
            $imageName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('storage/users'), $imageName);
        }

        auth()->user()->update([
            'name' => $request->name,
            'avatar' => $imageName,
        ]);

        return back()->with([
            'message' => "User profile has been updated !!!",
            'alert-type' => 'success'
        ]);
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|confirmed|max:200',
        ]);

        if (password_verify($request->old_password, auth()->user()->password)) {
            auth()->user()->update(['password' => Hash::make($request->password)]);
            auth()->logout();

            return back()->with([
                'message' => "User password updated successfully!!!",
                'alert-type' => 'success'
            ]);
        } else {
            return back()->with([
                'message' => "Old Password does not match!",
                'alert-type' => 'danger'
            ]);
        }
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:100',
            'username' => 'required|string|unique:users,username,' . $request->id,
            'password' => 'nullable|confirmed|max:200',
            'role' => 'required',
            'avatar' => 'nullable|file|image|mimes:jpg,jpeg,gif,png',
        ]);

        $user = User::findOrFail($request->id);

        $imageName = $user->avatar;
        if ($request->hasFile('avatar')) {
            $imageName = time() . '.' . $request->avatar->extension();
            $request->avatar->move(public_path('storage/users'), $imageName);
        }

        $user->update([
            'name' => $request->name,
            'username' => $request->username,
            'password' => $request->password ? Hash::make($request->password) : $user->password,
            'avatar' => $imageName
        ]);

        $user->syncRoles([$request->role]);

        return back()->with([
            'message' => "User has been updated!!!",
            'alert-type' => 'success'
        ]);
    }

    public function destroy(Request $request)
    {
        $user = User::findOrFail($request->id);

        if ($user->hasRole('super-admin')) {
            return back()->with([
                'message' => "Super admin cannot be deleted",
                'alert-type' => 'warning',
            ]);
        }

        $user->delete();

        return back()->with([
            'message' => "User has been deleted",
            'alert-type' => 'success',
        ]);
    }
}
