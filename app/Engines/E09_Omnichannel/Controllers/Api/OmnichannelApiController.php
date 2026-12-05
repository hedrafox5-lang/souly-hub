<?php
namespace App\Engines\E09_Omnichannel\Controllers\Api;

use App\Engines\E09_Omnichannel\Services\OmnichannelService;
use App\Models\WaConversation;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class OmnichannelApiController extends Controller
{
    public function index(OmnichannelService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E09',
            'health' => $service->getHealth(),
            'data' => WaConversation::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = WaConversation::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(OmnichannelService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
