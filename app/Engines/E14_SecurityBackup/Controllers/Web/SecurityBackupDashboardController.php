<?php
namespace App\Engines\E14_SecurityBackup\Controllers\Web;

use App\Engines\E14_SecurityBackup\Services\SecurityBackupService;
use App\Models\CapabilityHealthStatus;
use App\Models\AuditLog;
use Illuminate\Routing\Controller;

class SecurityBackupDashboardController extends Controller
{
    public function index(SecurityBackupService $service)
    {
        return view('engines.e14_security', [
            'engineCode' => 'E14',
            'engineName' => 'محرك الأمان والتدقيق والنسخ الاحتياطي',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => AuditLog::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
