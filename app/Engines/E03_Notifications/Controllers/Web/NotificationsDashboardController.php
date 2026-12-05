<?php
namespace App\Engines\E03_Notifications\Controllers\Web;

use App\Engines\E03_Notifications\Services\NotificationsService;
use App\Models\CapabilityHealthStatus;
use App\Models\CapturedNotification;
use Illuminate\Routing\Controller;

class NotificationsDashboardController extends Controller
{
    public function index(NotificationsService $service)
    {
        return view('engines.e03_notifications', [
            'engineCode' => 'E03',
            'engineName' => 'محرك الإشعارات والمحذوفات',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => CapturedNotification::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
