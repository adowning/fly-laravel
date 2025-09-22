<?php

    namespace App\Http\Middleware;

    use Closure;
    use Illuminate\Http\Request;
    use Symfony\Component\HttpFoundation\Response;

    class ApiKeyMiddleware
    {
        public function handle(Request $request, Closure $next): Response
        {
            $apiKey = $request->header('X-API-KEY');
            $expectedApiKey = env('APP_API_KEY'); // Or retrieve from database

            if (!$apiKey || $apiKey !== $expectedApiKey) {
                return response()->json(['message' => 'Unauthorized'], 401);
            }
          
            return $next($request);
        }
    }