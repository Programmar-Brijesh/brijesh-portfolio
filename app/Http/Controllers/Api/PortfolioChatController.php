<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\PortfolioChatRequest;
use App\Services\GeminiPortfolioChatService;
use Illuminate\Http\JsonResponse;

class PortfolioChatController extends Controller
{
    /**
     * Handle portfolio AI assistant chat requests.
     */
    public function chat(PortfolioChatRequest $request, GeminiPortfolioChatService $chatService): JsonResponse
    {
        $validated = $request->validated();

        $result = $chatService->generateReply(
            message: (string) $validated['message'],
            portfolioContext: $validated['portfolioContext'] ?? null,
            history: $validated['history'] ?? [],
        );

        if (! $result['ok']) {
            return response()->json([
                'error' => $result['error'] ?? 'Unable to process your request.',
            ], $result['status']);
        }

        return response()->json([
            'reply' => $result['reply'],
        ], 200);
    }
}
