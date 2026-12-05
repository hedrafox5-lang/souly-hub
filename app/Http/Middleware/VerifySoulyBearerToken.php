<?php
namespace App\Http\Middleware;

use App\Models\ExternalApiClient;
use App\Models\MobileDevice;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class VerifySoulyBearerToken
{
    public function handle(Request $request, Closure $next): Response
    {
        $token = $request->bearerToken() ?: $request->header('X-Souly-Token');
        if (!$token) {
            return $next($request);
        }
        $hash = hash('sha256', $token);
        if ($device = MobileDevice::where('api_token_hash', $hash)->first()) {
            $request->attributes->set('souly_device', $device);
            $device->update(['last_heartbeat_at' => now(), 'status' => 'online']);
        } elseif ($client = ExternalApiClient::where('api_token_hash', $hash)->where('is_active', true)->first()) {
            $request->attributes->set('souly_client', $client);
            $client->update(['last_used_at' => now()]);
        }
        return $next($request);
    }
}
