<?php
namespace App\Modules\M09_PersonalFinance\Controllers\Api;

use App\Models\FinanceTransaction;
use App\Modules\M09_PersonalFinance\Services\PersonalFinanceService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PersonalFinanceApiController extends Controller
{
    public function index(PersonalFinanceService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = FinanceTransaction::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
