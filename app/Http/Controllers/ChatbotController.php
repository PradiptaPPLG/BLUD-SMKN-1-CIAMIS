<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\AIService;

class ChatbotController extends Controller
{
    protected $aiService;

    public function __construct(AIService $aiService)
    {
        $this->aiService = $aiService;
    }

    public function chat(Request $request)
    {
        // Require CSRF token? Since it's /api, we usually don't have VerifyCsrfToken for api by default, 
        // but Laravel 11's new structure might not have separated middleware.
        // However, we will validate the input anyway.
        $request->validate([
            'message' => 'required|string|max:1000'
        ]);

        $message = $request->input('message');
        
        // Return JSON response safely
        return response()->json([
            'reply' => $this->aiService->sendMessage($message)
        ]);
    }
}
