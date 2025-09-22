<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\Log;

class GameApiController extends Controller
{
    /**
     * Handles incoming game-related API requests from a trusted server.
     *
     * @param Request $request
     * @param string $gameName The name of the game being played from the URL.
     * @return Response
     */
    public function handleRequest(Request $request, string $gameName)
    {
        // 1. Authenticate the server request via API Key
        $apiKey = $request->header('X-API-KEY');
        $expectedApiKey = env('APP_API_KEY');

        if (!$apiKey || $apiKey !== $expectedApiKey) {
            return response()->json(['message' => 'Unauthorized: Invalid API Key'], 401);
        }

        // 2. Manually decode the raw JSON payload from the request body
        $allData = json_decode($request->getContent(), true);
        
        // Handle potential JSON decoding errors
        if (json_last_error() !== JSON_ERROR_NONE) {
            Log::error('JSON Decode Error: ' . json_last_error_msg(), ['content' => $request->getContent()]);
            return response()->json(['message' => 'Bad Request: Malformed JSON.'], 400);
        }

        // Re-construct the expected data structures from the flat request data
        $user = $allData['user'] ?? null;
        $game = $allData['game'] ?? null;
        $shop = $allData['shop'] ?? null;
        $postData = $allData['postData'] ?? [];
        $sessionId = $allData['sessionId'] ?? null;
        $action = $allData['action'] ?? null;

        // Extract game-specific command data and state data from parsedBody
        // $postData = $allData['postData'] ?? $allData; // Fallback to all data for commands like bet.betlevel
        $gameStateData = $parsedBody['gameStateData'] ?? [];

        // 3. Validate that essential data is present
        if (!$user || !$sessionId || !$game || !$shop || !$action) {
            Log::error('Validation Failed', [
                'user' => $user, 'sessionId' => $sessionId, 'game' => $game, 'shop' => $shop, 'action' => $action
            ]);
            return response()->json(['message' => 'Bad Request: Missing required user, game, shop, sessionId, or action.'], 400);
        }

        $userId = $user['id'];

        // 4. Dynamically instantiate the correct game server class
        $serverClass = '\App\Games\\' . $gameName . '\Server';

        if (!class_exists($serverClass)) {
            Log::error('Game server class not found for game: ' . $gameName, ['class' => $serverClass]);
            return response()->json(['message' => 'Internal Server Error: Game not configured properly.'], 500);
        }

        $server = new $serverClass();

        // 5. Log the transaction details
        Log::info('Action: ' . $action);
        Log::info('Game: ' . $game['name'] . ' - Session: ' . $sessionId);
        Log::info('User ID: ' . $userId);

        // 6. Execute the game logic and return the response
         Log::info('Before handle');
         ob_start();
         $server->handle($action, $userId, $user, $game, $shop, $postData, $gameStateData);
         $responseContent = ob_get_clean();
         Log::info('After handle, content length: ' . strlen($responseContent));

        return response($responseContent)->header('Content-Type', 'application/json');
    }
}

