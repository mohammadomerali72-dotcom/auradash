<?php

namespace App\Http\Controllers;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class AIController extends Controller
{
    /**
     * Aura AI Chat Logic
     * Handles the communication between the User, MySQL, and Local Ollama.
     */
    public function chat(Request $request)
    {
        // 1. Validation: Ensure message is present
        $request->validate([
            'message' => 'required|string',
        ]);

        $userMessage = $request->input('message');

        // 2. Load Configuration from .env
        $ollamaUrl = env('OLLAMA_URL', 'http://localhost:11434');
        $model = env('OLLAMA_MODEL', 'tinyllama');

        try {
            /**
             * 3. Requesting Local Ollama Engine
             * System Instruction: Force AI to be professional and use Markdown.
             */
            $response = Http::timeout(300)->post($ollamaUrl . "/api/chat", [
                'model' => $model,
                'messages' => [
                    [
                        'role' => 'system', 
                        'content' => 'You are Aura AI, a professional and highly intelligent SaaS assistant. 
                                      Your goal is to provide clear, accurate, and high-value insights. 
                                      Always use Markdown formatting (bold, bullet points, code blocks) to make your answers professional and easy to read.'
                    ],
                    [
                        'role' => 'user', 
                        'content' => $userMessage
                    ]
                ],
                'stream' => false, // Set to false to get the full response at once
            ]);

            // Check if request was successful
            if ($response->failed()) {
                throw new \Exception("Ollama engine failed to respond.");
            }

            $data = $response->json();
            $aiResponse = $data['message']['content'] ?? "Aura AI is currently recalibrating its neural links. Please try again.";

            /**
             * 4. Save Conversation to Database
             * This allows the user to see their history on page refresh.
             */
            Message::create([
                'user_id' => Auth::id(),
                'user_message' => $userMessage,
                'ai_response' => $aiResponse,
            ]);

            // 5. Return JSON to the Frontend
            return response()->json([
                'status' => 'success',
                'reply' => $aiResponse
            ]);

        } catch (\Exception $e) {
            // Log the error for the developer
            Log::error("Aura AI Error: " . $e->getMessage());

            return response()->json([
                'status' => 'error',
                'reply' => "Neural Connection Offline: Ensure Ollama is running on your local machine. (" . $e->getMessage() . ")"
            ], 500);
        }
    }

    /**
     * Clear History Logic
     * Wipes all neural logs for the authenticated user.
     */
    public function clearHistory()
    {
        try {
            Message::where('user_id', Auth::id())->delete();
            return response()->json([
                'status' => 'success',
                'message' => 'Neural logs successfully wiped.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to clear history.'
            ], 500);
        }
    }
}