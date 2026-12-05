<?php
namespace App\Engines\E02_SmsFinance\Controllers\Web;

use App\Engines\E02_SmsFinance\Services\SmsFinanceService;
use App\Models\CapabilityHealthStatus;
use App\Models\SmsMessage;
use Illuminate\Routing\Controller;

class SmsFinanceDashboardController extends Controller
{
    public function index(SmsFinanceService $service)
    {
        return view('engines.e02_sms', [
            'engineCode' => 'E02',
            'engineName' => 'محرك SMS والـ OTP والمالي',
            'health' => $service->getHealth(),
            'allStatuses' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'records' => SmsMessage::orderByDesc('id')->limit(25)->get(),
        ]);
    }
}
