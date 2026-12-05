<?php
namespace App\Engines\E14_SecurityBackup\Controllers\Api;

use App\Engines\E14_SecurityBackup\Services\SecurityBackupService;
use App\Models\AuditLog;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;

class SecurityBackupApiController extends Controller
{
    public function index(SecurityBackupService $service): JsonResponse
    {
        return response()->json([
            'engine' => 'E14',
            'health' => $service->getHealth(),
            'data' => AuditLog::orderByDesc('id')->limit(50)->get(),
        ]);
    }

    public function store(Request $request): JsonResponse
    {
        $item = AuditLog::create($request->all());
        return response()->json(['status' => 'ok', 'data' => $item], 201);
    }

    public function ping(SecurityBackupService $service): JsonResponse
    {
        return response()->json($service->ping());
    }
}
