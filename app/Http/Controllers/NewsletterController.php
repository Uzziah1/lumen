<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function subscribe(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $existing = NewsletterSubscriber::where('email', $request->email)->first();

        if ($existing) {
            return response()->json([
                'message' => 'Vous êtes déjà abonné à notre newsletter.',
            ], 422);
        }

        NewsletterSubscriber::create(['email' => $request->email]);

        return response()->json([
            'message' => 'Merci ! Vous êtes maintenant abonné à notre newsletter.',
        ]);
    }
}