<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class TransformToDto
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        if ($request->expectsJson() && $response instanceof \Illuminate\Http\JsonResponse) {
            // Add any global DTO transformations here if needed
            $data = $response->getData(true);

            // Add metadata
            $data['meta'] = [
                'timestamp' => now()->toISOString(),
                'user' => auth()->user()?->only(['id', 'name', 'email']),
                'request_id' => $request->header('X-Request-ID', uniqid()),
            ];

            $response->setData($data);
        }

        return $response;
    }
}
