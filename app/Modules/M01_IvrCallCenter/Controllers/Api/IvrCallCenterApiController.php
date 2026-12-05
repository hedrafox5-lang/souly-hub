<?php
namespace App\Modules\M01_IvrCallCenter\Controllers\Api;

use App\Models\IvrTree;
use App\Modules\M01_IvrCallCenter\Services\IvrCallCenterService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class IvrCallCenterApiController extends Controller
{
    public function index(IvrCallCenterService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = IvrTree::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
