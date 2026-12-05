<?php
namespace App\Engines\E04_UiAutomation\Controllers\Api;

use App\Engines\E04_UiAutomation\Services\UiAutomationService;
use App\Models\MobileMacro;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class UiAutomationApiController extends Controller
{
    public function index(UiAutomationService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E04',
            'health' => $service->getHealth(),
            'data' => MobileMacro::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = MobileMacro::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(UiAutomationService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
