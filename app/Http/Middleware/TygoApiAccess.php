<?php

namespace App\Http\Middleware;

use App\Services\Tygo\ApiRules;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;

class TygoApiAccess
{
    public function handle(Request $request, Closure $next, string $scope)
    {
        $headers = ['Cache-Control' => 'no-store, private', 'X-Content-Type-Options' => 'nosniff'];
        $fail = static fn(int $code, string $message) => response()->json([
            'ok' => false, 'error' => $message,
        ], $code, $headers);
        // HTTP only for loopback development (not staging LAN / production).
        if (!$request->isSecure() && !(app()->environment('local', 'testing') &&
            in_array($request->getHost(), ['localhost', '127.0.0.1', '::1', '[::1]'], true) &&
            in_array($request->ip(), ['127.0.0.1', '::1'], true))) {
            return $fail(403, 'Se requiere HTTPS.');
        }

        $token = (string)$request->bearerToken();
        if (!ApiRules::validToken($token)) return $fail(401, 'Credencial inválida.');
        $hash = hash('sha256', $token);
        $device = DB::table('tygo_api_devices')->where('token_hash', $hash)->first();
        if (!$device || !hash_equals($device->token_hash, $hash) || !$device->active ||
            $device->expires_at <= gmdate('Y-m-d H:i:s')) {
            return $fail(401, 'Credencial inválida.');
        }
        $scopes = json_decode($device->scopes, true);
        if (!is_array($scopes) || !in_array($scope, $scopes, true)) {
            return $fail(403, 'El equipo no tiene permiso para esta consulta.');
        }
        $key = 'tygo-api-device:'.$device->id;
        if (RateLimiter::tooManyAttempts($key, 60)) {
            return $fail(429, 'Límite de consultas. Intenta de nuevo en un momento.')
                ->header('Retry-After', (string)RateLimiter::availableIn($key));
        }
        RateLimiter::hit($key, 60);
        $request->attributes->set('tygo_device', $device);
        $request->attributes->set('tygo_scopes', $scopes);
        // Do not set Auth::user: these are independent device credentials.
        $response = $next($request);
        foreach ($headers as $k => $v) $response->headers->set($k, $v);
        return $response;
    }
}
