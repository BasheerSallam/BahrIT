<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class ChatController extends Controller
{
    public function send(Request $request)
    {
        $request->validate([
            'message' => 'required|string|max:2000',
        ]);

        if (Setting::get('chatbot_enabled', '0') !== '1') {
            return response()->json(['error' => __('messages.chatbot_error')], 403);
        }

        $apiKey = Setting::get('chatbot_gemini_key', '');
        if (empty($apiKey)) {
            return response()->json(['error' => __('messages.chatbot_error')], 500);
        }

        $model = Setting::get('chatbot_model', 'gemini-2.0-flash');
        $allowedModels = ['gemini-2.0-flash', 'gemini-2.5-pro', 'gemini-2.0-flash-lite', 'gemini-1.5-pro', 'gemini-1.5-flash'];
        if (!in_array($model, $allowedModels)) {
            $model = 'gemini-2.0-flash';
        }
        $locale = app()->getLocale();
        $systemPrompt = Setting::get("chatbot_system_prompt_{$locale}", '');
        $message = $request->input('message');

        $payload = [
            'contents' => [
                [
                    'parts' => [
                        ['text' => $message],
                    ],
                ],
            ],
        ];

        if (!empty($systemPrompt)) {
            $payload['systemInstruction'] = [
                'parts' => [
                    ['text' => $systemPrompt],
                ],
            ];
        }

        try {
            $response = Http::timeout(30)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                    'X-Goog-Api-Key' => $apiKey,
                ])
                ->post("https://generativelanguage.googleapis.com/v1/models/{$model}:generateContent", $payload);

            if (!$response->successful()) {
                Log::warning('Gemini API request failed', ['status' => $response->status(), 'body' => $response->body()]);
                return response()->json(['error' => __('messages.chatbot_error')], 500);
            }

            $data = $response->json();
            $text = $data['candidates'][0]['content']['parts'][0]['text'] ?? __('messages.chatbot_error');

            if (!isset($data['candidates'][0]['content']['parts'][0]['text'])) {
                Log::warning('Gemini API unexpected response', ['response' => $data]);
            }

            return response()->json(['reply' => $text]);
        } catch (\Exception $e) {
            Log::error('Gemini API exception', ['message' => $e->getMessage()]);
            return response()->json(['error' => __('messages.chatbot_error')], 500);
        }
    }
}
