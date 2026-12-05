<?php
namespace App\Engines\E01_TelephonyIvr\Controllers\Api;

use App\Engines\E01_TelephonyIvr\Services\TelephonyIvrService;
use App\Models\CallSession;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class TelephonyIvrApiController extends Controller
{
    public function index(TelephonyIvrService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E01',
            'health' => $service->getHealth(),
            'data' => CallSession::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = CallSession::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(TelephonyIvrService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
