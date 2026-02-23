<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Http\Helpers\Response as ResponseApi;

class CheckApiToken
{ 
    use ResponseApi;
    public function handle(Request $request, Closure $next)
    {
        $headerToken = $request->header('X-api-token');
        $envToken = env('TOKEN_API');

        if (!$headerToken || $headerToken !== $envToken) {
            return $this->responseapi('Invalid or missing Secretkey token', false, 401);
        }

        return $next($request);
    }
}
