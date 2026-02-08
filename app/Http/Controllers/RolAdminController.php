<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\Permission\Models\Role;
use App\Models\User;

class RolAdminController extends Controller
{
    public function index()
    {
        $roles = Role::all();
        $usuarios = User::all();
        return view('superadmin.roles.index', compact('roles', 'usuarios'));
    }

    public function assign(Request $request)
    {
        $user = User::findOrFail($request->user_id);
        $user->syncRoles([$request->role]);
        return redirect()->route('superadmin.roles.index')->with('status', 'Rol asignado correctamente.');
    }
}
