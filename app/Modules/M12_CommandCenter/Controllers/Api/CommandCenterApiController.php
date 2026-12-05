<?php
namespace App\Modules\M12_CommandCenter\Controllers\Api;

use App\Models\CapabilityHealthStatus;
use App\Modules\M12_CommandCenter\Services\CommandCenterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class CommandCenterApiController extends Controller
{
    public function index(CommandCenterService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = CapabilityHealthStatus::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
