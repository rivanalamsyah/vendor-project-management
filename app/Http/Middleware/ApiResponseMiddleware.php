<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ApiResponseMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Only modify JSON responses
        if ($request->expectsJson() || $request->is('api/*')) {
            $originalContent = json_decode($response->getContent(), true);

            if ($response->isSuccessful()) {
                $response->setContent(json_encode([
                    'success' => true,
                    'data' => $originalContent,
                    'message' => 'Request successful'
                ]));
            } elseif ($response->isClientError()) {
                $response->setContent(json_encode([
                    'success' => false,
                    'data' => null,
                    'message' => $originalContent['message'] ?? 'Validation failed',
                    'errors' => $originalContent['errors'] ?? []
                ]));
            } elseif ($response->isServerError()) {
                $response->setContent(json_encode([
                    'success' => false,
                    'data' => null,
                    'message' => 'Internal server error'
                ]));
            }
        }

        return $response;
    }
}
