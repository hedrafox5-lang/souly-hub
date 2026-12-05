<?php
namespace App\Engines\E13_RelayFactory\Controllers\Api;

use App\Engines\E13_RelayFactory\Services\RelayFactoryService;
use App\Models\RelayFactoryRun;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class RelayFactoryApiController extends Controller
{
    public function index(RelayFactoryService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E13',
            'health' => $service->getHealth(),
            'data' => RelayFactoryRun::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = RelayFactoryRun::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(RelayFactoryService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
