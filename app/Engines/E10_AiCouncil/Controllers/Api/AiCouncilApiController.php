<?php
namespace App\Engines\E10_AiCouncil\Controllers\Api;

use App\Engines\E10_AiCouncil\Services\AiCouncilService;
use App\Models\AiAgent;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class AiCouncilApiController extends Controller
{
    public function index(AiCouncilService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E10',
            'health' => $service->getHealth(),
            'data' => AiAgent::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = AiAgent::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(AiCouncilService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
