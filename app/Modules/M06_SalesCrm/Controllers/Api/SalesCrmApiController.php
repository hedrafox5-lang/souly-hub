<?php
namespace App\Modules\M06_SalesCrm\Controllers\Api;

use App\Models\SalesDeal;
use App\Modules\M06_SalesCrm\Services\SalesCrmService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SalesCrmApiController extends Controller
{
    public function index(SalesCrmService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = SalesDeal::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
