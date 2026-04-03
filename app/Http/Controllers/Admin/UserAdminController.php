<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;

class UserAdminController extends Controller
{
    public function index()
    {
        $users = User::withCount('orders')->latest()->get();
        return response()->json($users);
    }

    public function ban(Request $request, $id)
    {
        $data = $request->validate([
            'banned_reason' => 'nullable|string|max:255',
        ]);

        $user = User::findOrFail($id);
        $user->update([
            'is_banned'     => true,
            'banned_reason' => $data['banned_reason'] ?? 'Non spécifiée',
        ]);

        // Révoquer tous les tokens
        $user->tokens()->delete();

        return response()->json(['message' => 'Utilisateur banni']);
    }

    public function unban($id)
    {
        $user = User::findOrFail($id);
        $user->update([
            'is_banned'     => false,
            'banned_reason' => null,
        ]);

        return response()->json(['message' => 'Utilisateur débanni']);
    }
}