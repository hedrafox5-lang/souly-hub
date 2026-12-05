<?php
namespace App\Engines\E07_HardwareTermux\Controllers\Api;

use App\Engines\E07_HardwareTermux\Services\HardwareTermuxService;
use App\Models\Geofence;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class HardwareTermuxApiController extends Controller
{
    public function index(HardwareTermuxService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E07',
            'health' => $service->getHealth(),
            'data' => Geofence::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = Geofence::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(HardwareTermuxService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
