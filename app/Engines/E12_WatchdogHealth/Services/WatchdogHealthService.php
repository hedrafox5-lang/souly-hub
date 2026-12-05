<?php
namespace App\Engines\E12_WatchdogHealth\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\CapabilityHealthStatus;

class WatchdogHealthService extends AbstractSoulyEngine
{
    protected string $code = 'E12';
    protected string $name = 'محرك المراقبة والتشخيص';
    protected string $bindingTarget = 'apk_bound';

    public function listRecent(int $limit = 30)
    {
        return CapabilityHealthStatus::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return CapabilityHealthStatus::create($data);
    }
}
