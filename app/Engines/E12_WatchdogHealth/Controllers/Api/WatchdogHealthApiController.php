<?php
namespace App\Engines\E12_WatchdogHealth\Controllers\Api;

use App\Engines\E12_WatchdogHealth\Services\WatchdogHealthService;
use App\Models\CapabilityHealthStatus;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WatchdogHealthApiController extends Controller
{
    public function index(WatchdogHealthService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E12',
            'health' => $service->getHealth(),
            'data' => CapabilityHealthStatus::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = CapabilityHealthStatus::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(WatchdogHealthService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
