<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class OrderAdminController extends Controller
{
    // Liste de toutes les commandes
    public function index(Request $request)
    {
        $query = Order::with('user', 'address', 'items.product.category')->latest();

        // Filtrer par statut
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $orders = $query->paginate(15);

        return response()->json($orders);
    }

    // Détail d'une commande
    public function show($id)
    {
        $order = Order::with('user', 'address', 'items.product')->find($id);

        if (!$order) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        return response()->json($order);
    }

    // Mettre à jour le statut d'une commande
    public function update(Request $request, $id)
    {
        $order = Order::find($id);

        if (!$order) {
            return response()->json(['message' => 'Commande introuvable'], 404);
        }

        $data = $request->validate([
            'status' => 'required|in:pending,processing,shipped,delivered,cancelled',
        ]);

        $order->update($data);

        $order->load('user', 'address', 'items.product');

        return response()->json($order);
    }
}