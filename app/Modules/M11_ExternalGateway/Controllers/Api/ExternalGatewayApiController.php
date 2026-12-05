<?php
namespace App\Modules\M11_ExternalGateway\Controllers\Api;

use App\Models\ExternalApiClient;
use App\Modules\M11_ExternalGateway\Services\ExternalGatewayService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class ExternalGatewayApiController extends Controller
{
    public function index(ExternalGatewayService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = ExternalApiClient::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
