<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    // Historique des commandes du client
    public function index(Request $request)
    {
        $orders = Order::with('items.product', 'address')
            ->where('user_id', $request->user()->id)
            ->latest()
            ->get();

        return response()->json($orders);
    }

    // Détail d'une commande
    public function show(Request $request, $id)
    {
        $order = Order::with('items.product', 'address')
            ->where('user_id', $request->user()->id)
            ->find($id);

        if (!$order) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        return response()->json($order);
    }

    // Créer une commande depuis le panier
    public function store(Request $request)
    {
        $user = $request->user();

        // Vérifier que l'utilisateur a une adresse
        if (!$user->address) {
            return response()->json([
                'message' => 'Veuillez ajouter une adresse avant de commander',
            ], 422);
        }

        // Récupérer le panier
        $cart = Cart::with('items.product')
            ->where('user_id', $user->id)
            ->first();

        if (!$cart || $cart->items->isEmpty()) {
            return response()->json([
                'message' => 'Votre panier est vide',
            ], 422);
        }

        // Calculer le total
        $total = $cart->items->sum(function ($item) {
    $product = $item->product->load('labels');
    return $product->effective_price * $item->quantity;
});

        // Créer la commande
        $order = Order::create([
            'user_id'    => $user->id,
            'address_id' => $user->address->id,
            'total'      => $total,
            'status'     => 'pending',
        ]);

        // Créer les items de la commande
        foreach ($cart->items as $item) {
    $product = $item->product->load('labels');
    $order->items()->create([
        'product_id' => $item->product_id,
        'quantity'   => $item->quantity,
        'price'      => $product->effective_price,
        'size'       => $item->size,
    ]);
}

        // Vider le panier après commande
        $cart->items()->delete();

        $order->load('items.product', 'address');

        return response()->json($order, 201);
    }
}