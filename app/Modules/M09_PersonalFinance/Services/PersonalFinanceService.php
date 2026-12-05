<?php
namespace App\Modules\M09_PersonalFinance\Services;

use App\Models\FinanceTransaction;
use App\Models\CapabilityHealthStatus;

class PersonalFinanceService
{
    public function summary(): array
    {
        return [
            'module' => 'M09',
            'name' => 'المالية الشخصية والتدفق النقدي',
            'total_records' => FinanceTransaction::count(),
            'recent' => FinanceTransaction::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M09')->first(),
        ];
    }
}
