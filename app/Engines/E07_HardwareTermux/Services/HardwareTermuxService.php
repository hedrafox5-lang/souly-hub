<?php
namespace App\Engines\E07_HardwareTermux\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\Geofence;

class HardwareTermuxService extends AbstractSoulyEngine
{
    protected string $code = 'E07';
    protected string $name = 'محرك العتاد والموقع وTermux';
    protected string $bindingTarget = 'termux_bound';

    public function listRecent(int $limit = 30)
    {
        return Geofence::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return Geofence::create($data);
    }
}
