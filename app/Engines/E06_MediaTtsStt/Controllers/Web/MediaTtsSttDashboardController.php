<?php
namespace App\Engines\E06_MediaTtsStt\Controllers\Web;

use App\Engines\E06_MediaTtsStt\Services\MediaTtsSttService;
use App\Models\CapabilityHealthStatus;
use App\Models\DeviceFileMedia;
use Illuminate\Routing\Controller;

class MediaTtsSttDashboardController extends Controller
{
    public function index(MediaTtsSttService $service)
    {
        return view('engines.e06_media', [
            'engineCode' => 'E06',
            'engineName' => 'محرك الصوت والملفات والحافظة',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => DeviceFileMedia::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
