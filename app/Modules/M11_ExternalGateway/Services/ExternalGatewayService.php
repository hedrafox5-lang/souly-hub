<?php
namespace App\Modules\M11_ExternalGateway\Services;

use App\Models\ExternalApiClient;
use App\Models\CapabilityHealthStatus;

class ExternalGatewayService
{
    public function summary(): array
    {
        return [
            'module' => 'M11',
            'name' => 'بوابة الوكلاء والأنظمة الخارجية',
            'total_records' => ExternalApiClient::count(),
            'recent' => ExternalApiClient::orderByDesc('id')->limit(20)->get(),
            'health' => CapabilityHealthStatus::where('code', 'M11')->first(),
        ];
    }
}
