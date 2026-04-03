<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Label;
use Illuminate\Http\Request;

class LabelAdminController extends Controller
{
    // Liste des labels
    public function index()
    {
        $labels = Label::withCount('products')->get();

        return response()->json($labels);
    }

    // Détail d'un label
    public function show($id)
    {
        $label = Label::withCount('products')->find($id);

        if (!$label) {
            return response()->json(['message' => 'Label introuvable'], 404);
        }

        return response()->json($label);
    }

    // Créer un label
    public function store(Request $request)
    {
        $data = $request->validate([
            'name'  => 'required|string|max:255|unique:labels,name',
            'color' => 'required|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $label = Label::create($data);

        return response()->json($label, 201);
    }

    // Mettre à jour un label
    public function update(Request $request, $id)
    {
        $label = Label::find($id);

        if (!$label) {
            return response()->json(['message' => 'Label introuvable'], 404);
        }

        $data = $request->validate([
            'name'  => 'sometimes|string|max:255|unique:labels,name,' . $id,
            'color' => 'sometimes|string|regex:/^#[0-9A-Fa-f]{6}$/',
        ]);

        $label->update($data);

        return response()->json($label);
    }

    // Supprimer un label
    public function destroy($id)
    {
        $label = Label::find($id);

        if (!$label) {
            return response()->json(['message' => 'Label introuvable'], 404);
        }

        $label->products()->detach();
        $label->delete();

        return response()->json(['message' => 'Label supprimé']);
    }
}