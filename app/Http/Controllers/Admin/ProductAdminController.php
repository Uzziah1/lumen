<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProductAdminController extends Controller
{
    // Liste des produits
    public function index()
    {
        $products = Product::with('category', 'labels')->latest()->paginate(15);

        return response()->json($products);
    }

    // Détail d'un produit
    public function show($id)
    {
        $product = Product::with('category', 'labels')->find($id);

        if (!$product) {
            return response()->json(['message' => 'Produit introuvable'], 404);
        }

        return response()->json($product);
    }

    // Créer un produit
    public function store(Request $request)
    {
        $data = $request->validate([
    'name'        => 'required|string|max:255',
    'description' => 'nullable|string',
    'price'       => 'required|numeric|min:0',
    'price_promo' => 'nullable|numeric|min:0',
    'category_id' => 'nullable|exists:categories,id',
    'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    'labels'      => 'nullable|array',
    'labels.*'    => 'exists:labels,id',
]);


        // Gestion de l'image
        if ($request->hasFile('image')) {
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product = Product::create($data);

        // Attacher les labels
        if (!empty($data['labels'])) {
            $product->labels()->sync($data['labels']);
        }

        $product->load('category', 'labels');

        return response()->json($product, 201);
    }

    // Mettre à jour un produit
    public function update(Request $request, $id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produit introuvable'], 404);
        }

        $data = $request->validate([
    'name'        => 'sometimes|string|max:255',
    'description' => 'nullable|string',
    'price'       => 'sometimes|numeric|min:0',
    'price_promo' => 'nullable|numeric|min:0',
    'category_id' => 'nullable|exists:categories,id',
    'image'       => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
    'labels'      => 'nullable|array',
    'labels.*'    => 'exists:labels,id',
]);
        // Gestion de l'image
        if ($request->hasFile('image')) {
            // Supprimer l'ancienne image
            if ($product->image) {
                Storage::disk('public')->delete($product->image);
            }
            $data['image'] = $request->file('image')->store('products', 'public');
        }

        $product->update($data);

        // Mettre à jour les labels
        if (isset($data['labels'])) {
            $product->labels()->sync($data['labels']);
        }

        $product->load('category', 'labels');

        return response()->json($product);
    }

    // Supprimer un produit
    public function destroy($id)
    {
        $product = Product::find($id);

        if (!$product) {
            return response()->json(['message' => 'Produit introuvable'], 404);
        }

        // Supprimer l'image
        if ($product->image) {
            Storage::disk('public')->delete($product->image);
        }

        $product->labels()->detach();
        $product->delete();

        return response()->json(['message' => 'Produit supprimé']);
    }
}