<?php

namespace App\Http\Controllers\Public;

use App\Http\Controllers\Controller;
use App\Models\ChatbotFaq;
use App\Services\ChatbotService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Inertia\Inertia;
use Inertia\Response;

class AssistantController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('Assistant/Index', [
            'faqs' => ChatbotFaq::where('is_active', true)->orderBy('sort_order')->get(),
        ]);
    }

    public function ask(Request $request, ChatbotService $chatbot): JsonResponse
    {
        $validated = $request->validate([
            'message' => ['required', 'string', 'max:600'],
            'session_token' => ['nullable', 'string', 'max:80'],
        ]);

        $token = ($validated['session_token'] ?? null) ?: Str::uuid()->toString();
        $result = $chatbot->answer($validated['message'], $token, $request->ip());

        return response()->json($result);
    }
}
