<?php
namespace App\Modules\M06_SalesCrm\Services;

use App\Models\SalesDeal;
use App\Models\CapabilityHealthStatus;

class SalesCrmService
{
    public function summary(): array
    {
        return [
            'module' => 'M06',
            'name' => 'المبيعات وخط الأنابيب والمنتجات',
            'total_records' => SalesDeal::count(),
            'recent' => SalesDeal::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M06')->first(),
        ];
    }
}
