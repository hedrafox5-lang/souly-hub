<?php
namespace App\Modules\M07_PhoneControl\Controllers\Api;

use App\Models\MobileCommand;
use App\Modules\M07_PhoneControl\Services\PhoneControlService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class PhoneControlApiController extends Controller
{
    public function index(PhoneControlService $service): JsonResponse
    {
        return response()->json($service->summary());
    }

    public function store(Request $request): JsonResponse
    {
        $row = MobileCommand::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $row], 201);
    }
}
