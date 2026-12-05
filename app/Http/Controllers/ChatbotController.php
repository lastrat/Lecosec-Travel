<?php

namespace App\Http\Controllers;

use App\Support\ChatAssistant;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

/**
 * Réponses de l'assistant IA du chatbot.
 * Renvoie 503 si l'IA est indisponible : le navigateur se replie alors sur la FAQ.
 */
class ChatbotController extends Controller
{
    public function reply(Request $request): JsonResponse
    {
        $data = $request->validate([
            'message' => ['required', 'string', 'max:300'],
            'history' => ['nullable', 'array', 'max:12'],
            'history.*.role' => ['required', 'in:user,bot'],
            'history.*.text' => ['required', 'string', 'max:2000'],
        ]);

        $locale = in_array(app()->getLocale(), ['fr', 'en'], true) ? app()->getLocale() : 'fr';
        $answer = ChatAssistant::reply(trim($data['message']), $data['history'] ?? [], $locale);

        return $answer
            ? response()->json($answer)
            : response()->json(['error' => 'unavailable'], 503);
    }
}
