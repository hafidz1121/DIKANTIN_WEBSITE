<?php

namespace App\Http\Middleware;

use App\Models\Customer;
use App\Models\Kurir;
use App\Models\User;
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
        if ($token != null) {
            $customer = Customer::where('token', $token)->first();
            $kurir = Kurir::where('token', $token)->first();
            $kantin = User::where('token', $token)->first();
            $user = '';

            if(isset($customer)){
                $user = $customer->email;
            } elseif (isset($kurir)) {
                $user = $kurir->email;
            } elseif (isset($kantin)) {
                $user = $kantin->email;
            } else {
                $user = 'guest';
            }

        } else {
            if ($request->has('id_kantin')) {
                $user = User::where('id_kantin', $request->id_kantin)->first()->email;
            } elseif ($request->has('id_kurir')) {
                $user = Kurir::where('id_kurir', $request->id_kurir)->first()->email;
            } else {
                $user = 'guest';
            }
        }

        $tempPassword = '';
        if ($request->has('password')) {
            $tempPassword = $request->password;
            $request->merge(['password' => '***']);
        }

        Log::info('Request: ' . $request->fullUrl(), [
            'method' => $request->method(),
            'ip' => $request->ip(),
            'user_agent' => $request->userAgent(),
            'request' => $request->all(),
            'user' => $request->user() ? $request->user()->email : $user
        ]);

        if ($tempPassword != '') {
            $request->merge(['password' => $tempPassword]);
        }

        return $next($request);
    }
}
