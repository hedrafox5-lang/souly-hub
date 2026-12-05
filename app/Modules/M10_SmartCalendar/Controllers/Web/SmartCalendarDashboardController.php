<?php
namespace App\Modules\M10_SmartCalendar\Controllers\Web;

use App\Models\CapabilityHealthStatus;
use App\Models\HitlApproval;
use App\Models\MobileDevice;
use App\Models\CalendarEventReminder;
use App\Modules\M10_SmartCalendar\Services\SmartCalendarService;
use Illuminate\Routing\Controller;

class SmartCalendarDashboardController extends Controller
{
    public function index(SmartCalendarService $service)
    {
        return view('modules.m10_calendar', [
            'moduleCode' => 'M10',
            'moduleName' => 'التقويم والمواعيد والتذكيرات',
            'summary' => $service->summary(),
            'records' => CalendarEventReminder::orderByDesc('id')->limit(30)->get(),
            'allEngines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'allModules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'pendingHitl' => HitlApproval::where('status', 'pending')->latest()->limit(10)->get(),
            'device' => MobileDevice::first(),
        ]);
    }
}
