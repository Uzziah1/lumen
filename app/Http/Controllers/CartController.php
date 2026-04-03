<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use Illuminate\Http\Request;

class CartController extends Controller
{
    // Récupérer le panier de l'utilisateur connecté
    public function index(Request $request)
    {
        $cart = Cart::with('items.product.labels', 'items.product.category')
            ->firstOrCreate(['user_id' => $request->user()->id]);

        return response()->json($cart);
    }

    // Ajouter un produit au panier
    public function store(Request $request)
{
    $data = $request->validate([
        'product_id' => 'required|exists:products,id',
        'quantity'   => 'required|integer|min:1',
        'size'       => 'nullable|string|max:10',
    ]);

    $product = Product::findOrFail($data['product_id']);
    $cart = Cart::firstOrCreate(['user_id' => $request->user()->id]);

    $item = $cart->items()
        ->where('product_id', $product->id)
        ->where('size', $data['size'] ?? null)
        ->first();

    if ($item) {
        $item->update(['quantity' => $item->quantity + $data['quantity']]);
    } else {
        $cart->items()->create([
            'product_id' => $product->id,
            'quantity'   => $data['quantity'],
            'size'       => $data['size'] ?? null,
        ]);
    }

    $cart->load('items.product.labels', 'items.product.category');
    return response()->json($cart, 201);
}

    // Supprimer un item du panier
    public function destroy(Request $request, $id)
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if (!$cart) {
            return response()->json(['message' => 'Panier introuvable'], 404);
        }

        $item = $cart->items()->where('id', $id)->first();

        if (!$item) {
            return response()->json(['message' => 'Article introuvable'], 404);
        }

        $item->delete();

        $cart->load('items.product.labels', 'items.product.category');

        return response()->json($cart);
    }

    // Vider le panier
    public function clear(Request $request)
    {
        $cart = Cart::where('user_id', $request->user()->id)->first();

        if ($cart) {
            $cart->items()->delete();
        }

        return response()->json(['message' => 'Panier vidé']);
    }
}