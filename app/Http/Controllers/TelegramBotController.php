<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class TelegramBotController extends Controller
{
    public function webhook(Request $request)
    {
        $message = $request->input('message.text');
        $chatId  = $request->input('message.chat.id');

        // kalau user tekan START
        if ($message === '/start') {
            Http::post("https://api.telegram.org/bot".env('TELEGRAM_BOT_TOKEN')."/sendMessage", [
                'chat_id' => $chatId,
                'text' => "👋 Halo, salam hangat!\n\nSelamat datang di Bot Telegram MySerti ✨\n Pembuatan sertifikat jauh lebih mudah dan cepat\nKritik dan Saran Website akan dikirim melalui bot ini 😊",
                'reply_markup' => [
                'inline_keyboard' => [
                    [
                        [
                            'text' => '📱 Buka Mini App',
                            'web_app' => [
                                'url' => 'https://myserti.com'
                            ]
                        ]
                    ]
                ]
            ]
            ]);
        }

        return response()->json(['ok' => true]);
    }

    public function handleFeedback(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'message' => 'required|min:10'
        ]);

        $text = "📢 <b>FEEDBACK BARU</b>\n"
              . "👤 Nama: {$request->name}\n"
              . "📧 Email: {$request->email}\n"
              . "💬 Pesan:\n{$request->message}";

        try {
            $responseZahra1 = Http::post("https://api.telegram.org/bot".env('TELEGRAM_BOT_TOKEN')."/sendMessage", [
                'chat_id' => env('TELEGRAM_CHAT_ZAHRA'),
                'text' => $text,
                'parse_mode' => 'HTML'
            ]);
            
            $responseZahra2 = Http::post("https://api.telegram.org/bot".env('TELEGRAM_BOT_TOKEN')."/sendMessage", [
                'chat_id' => env('TELEGRAM_ID_ZAHRA2'),
                'text' => $text,
                'parse_mode' => 'HTML'
            ]);

            if ($responseZahra1->successful() && $responseZahra2->successful()) {
                return back()->with('success', 'Terima kasih! Pesan terkirim ke bot. Silakan buka email untuk melihat balasan dari pihak developer');
            } else {
               $errors = [];

                if (! $responseZahra1->successful()) {
                    $error = $responseZahra1->json();
                    $errors[] = 'Bot Zahra 1: ' . ($error['description'] ?? 'Unknown error');
                    \Log::error('Telegram API error (Bot 1): ' . json_encode($error));
                }


                if (! $responseZahra2->successful()) {
                    $error = $responseZahra2->json();
                    $errors[] = 'Bot Zahra 2: ' . ($error['description'] ?? 'Unknown error');
                    \Log::error('Telegram API error (Bot Zahra 2): ' . json_encode($error));
                }

                return back()->with(
                    'error',
                    'Gagal mengirim pesan: ' . implode(' | ', $errors)
                );
            }
            
        } catch (\Exception $e) {
            \Log::error('Telegram error: '.$e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'input' => $request->all()
            ]);
            return back()->with('error', 'Gagal mengirim pesan: '.$e->getMessage());
        }
    }
}