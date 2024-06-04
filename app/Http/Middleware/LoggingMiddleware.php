<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use App\Models\Kurir;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Symfony\Component\HttpFoundation\Response;

class LoggingMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        // log every request with info level
        $token = $request->bearerToken();
        $user = Customer::where('token', $token)->first();
        $kurir = Kurir::where('token', $token)->first();

        if(isset($user)){
            $user = $user->email;
        } elseif (isset($kurir)) {
            $user = $kurir->email;
        } else {
            $user = 'guest';
        }

        Log::info('Request: ' . $request->fullUrl(), [
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request' => $request->all(),
            'user' => $request->user() ? $request->user()->email : $user
        ]);
        return $next($request);
    }
}
