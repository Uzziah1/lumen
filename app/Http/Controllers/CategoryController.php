<?php

namespace App\Http\Controllers;

use App\Models\Category;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    // Liste des catégories
    public function index()
    {
        $categories = Category::withCount('products')->get();

        return response()->json($categories);
    }

    // Détail d'une catégorie avec ses produits
    public function show($id)
    {
        $category = Category::with(['products' => function ($query) {
            $query->with('labels')->latest();
        }])->withCount('products')->find($id);

        if (!$category) {
            return response()->json(['message' => 'Catégorie introuvable'], 404);
        }

        return response()->json($category);
    }
}