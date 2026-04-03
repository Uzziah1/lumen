<?php

namespace App\Http\Controllers;

use App\Models\Address;
use Illuminate\Http\Request;

class AddressController extends Controller
{
    public function show(Request $request)
    {
        $address = $request->user()->address;
        if (!$address) {
            return response()->json(['message' => 'Aucune adresse trouvée'], 404);
        }
        return response()->json($address);
    }

    public function store(Request $request)
    {
        $user = $request->user();

        if ($user->address) {
            return response()->json(['message' => 'Vous avez déjà une adresse'], 422);
        }

        $data = $request->validate([
            'address'  => 'required|string',
            'city'     => 'required|string|max:255',
            'country'  => 'required|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
        ]);

        $address = $user->address()->create($data);
        return response()->json($address, 201);
    }

    public function update(Request $request)
    {
        $user = $request->user();

        $data = $request->validate([
            'address'  => 'sometimes|string',
            'city'     => 'sometimes|string|max:255',
            'country'  => 'sometimes|string|max:255',
            'whatsapp' => 'nullable|string|max:20',
        ]);

        if (!$user->address) {
            return response()->json(['message' => 'Aucune adresse à mettre à jour'], 404);
        }

        $user->address->update($data);
        return response()->json($user->address);
    }
}