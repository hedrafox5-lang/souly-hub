<?php
namespace App\Modules\M04_WhatsappOps\Controllers\Api;

use App\Models\WaConversation;
use App\Modules\M04_WhatsappOps\Services\WhatsappOpsService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class WhatsappOpsApiController extends Controller
{
    public function index(WhatsappOpsService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = WaConversation::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
