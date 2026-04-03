<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\NewsletterSubscriber;
use Illuminate\Http\Request;
use GuzzleHttp\Client;

class NewsletterAdminController extends Controller
{
    public function index()
    {
        $subscribers = NewsletterSubscriber::latest()->get();
        return response()->json($subscribers);
    }

    public function destroy($id)
    {
        $subscriber = NewsletterSubscriber::findOrFail($id);
        $subscriber->delete();
        return response()->json(['message' => 'Abonné supprimé']);
    }

    public function uploadImage(Request $request)
{
    $request->validate([
        'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:3048',
    ]);

    $path = $request->file('image')->store('newsletter', 'public');
    $url = url('storage/' . $path);

    return response()->json(['url' => $url]);
}

    public function destroyAll()
    {
        NewsletterSubscriber::truncate();
        return response()->json(['message' => 'Tous les abonnés ont été supprimés']);
    }

    public function send(Request $request)
{
    $data = $request->validate([
        'subject'   => 'required|string|max:255',
        'content'   => 'required|string',
        'image_url' => 'nullable|string',
    ]);

    $subscribers = NewsletterSubscriber::all();

    if ($subscribers->isEmpty()) {
        return response()->json(['message' => 'Aucun abonné'], 422);
    }

    $errors = 0;
    $sent = 0;

    foreach ($subscribers as $subscriber) {
        try {
            \Mail::html(
                $this->buildHtml($data['subject'], $data['content'], $data['image_url'] ?? null),
                function ($message) use ($subscriber, $data) {
                    $message->to($subscriber->email)
                            ->subject($data['subject']);
                }
            );
            $sent++;
        } catch (\Exception $e) {
            $errors++;
            \Log::error('Mail error: ' . $e->getMessage());
        }
    }

    return response()->json([
        'message' => "Newsletter envoyée à {$sent} abonné(s)." . ($errors > 0 ? " {$errors} échec(s)." : ''),
        'sent'    => $sent,
        'errors'  => $errors,
    ]);
}
    private function buildHtml(string $subject, string $content, ?string $imageUrl = null): string
{
    $contentHtml = nl2br(htmlspecialchars($content));

    $imageBlock = $imageUrl ? "
    <tr>
        <td style='padding:0;'>
            <img src='{$imageUrl}' alt='Newsletter' style='width:100%;max-width:600px;height:auto;display:block;border-radius:0;' />
        </td>
    </tr>" : '';

    return <<<HTML
    <!DOCTYPE html>
    <html>
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
    </head>
    <body style="margin:0;padding:0;background:#f4f4f5;font-family:Arial,sans-serif;">
        <table width="100%" cellpadding="0" cellspacing="0" style="background:#f4f4f5;padding:40px 20px;">
            <tr>
                <td align="center">
                    <table width="600" cellpadding="0" cellspacing="0" style="background:#ffffff;border-radius:16px;overflow:hidden;max-width:600px;width:100%;">

                        <!-- Header -->
                        <tr>
                            <td style="background:#111827;padding:32px 40px;text-align:center;">
                                <h1 style="color:#ffffff;font-size:24px;font-weight:900;margin:0;letter-spacing:2px;text-transform:uppercase;">LUMENWEAR</h1>
                            </td>
                        </tr>

                        <!-- Image optionnelle -->
                        {$imageBlock}

                        <!-- Contenu -->
                        <tr>
                            <td style="padding:40px;">
                                <h2 style="color:#111827;font-size:20px;font-weight:700;margin:0 0 20px 0;">{$subject}</h2>
                                <p style="color:#6b7280;font-size:15px;line-height:1.7;margin:0 0 30px 0;">{$contentHtml}</p>
                                <a href="http://localhost:5173" style="display:inline-block;background:#2563eb;color:#ffffff;padding:14px 32px;border-radius:10px;text-decoration:none;font-weight:700;font-size:14px;">
                                    Visiter la boutique →
                                </a>
                            </td>
                        </tr>

                        <!-- Footer -->
                        <tr>
                            <td style="background:#f9fafb;padding:24px 40px;text-align:center;border-top:1px solid #e5e7eb;">
                                <p style="color:#9ca3af;font-size:12px;margin:0;">
                                    Vous recevez cet email car vous êtes abonné à la newsletter Lumenwear.<br>
                                    <a href="http://localhost:5173" style="color:#9ca3af;">Se désinscrire</a>
                                </p>
                            </td>
                        </tr>

                    </table>
                </td>
            </tr>
        </table>
    </body>
    </html>
    HTML;
}
}