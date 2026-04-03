<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Admin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class AdminSettingsController extends Controller
{
    // Liste des admins — super admin seulement
    public function index(Request $request)
    {
        if (!$request->user()->is_super_admin) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $admins = Admin::all();
        return response()->json($admins);
    }

    // Créer un admin
    public function store(Request $request)
    {
        if (!$request->user()->is_super_admin) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $data = $request->validate([
            'name'     => 'required|string|max:255',
            'email'    => 'required|email|unique:admins,email',
            'password' => 'required|string|min:6',
        ]);

        $admin = Admin::create([
            'name'           => $data['name'],
            'email'          => $data['email'],
            'password'       => Hash::make($data['password']),
            'is_super_admin' => false,
        ]);

        return response()->json($admin, 201);
    }

    // Supprimer un admin
    public function destroy(Request $request, $id)
    {
        if (!$request->user()->is_super_admin) {
            return response()->json(['message' => 'Accès refusé'], 403);
        }

        $admin = Admin::findOrFail($id);

        if ($admin->is_super_admin) {
            return response()->json(['message' => 'Impossible de supprimer un super admin'], 422);
        }

        $admin->tokens()->delete();
        $admin->delete();

        return response()->json(['message' => 'Admin supprimé']);
    }
}