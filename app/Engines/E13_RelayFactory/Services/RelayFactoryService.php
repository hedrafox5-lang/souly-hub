<?php
namespace App\Engines\E13_RelayFactory\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\RelayFactoryRun;

class RelayFactoryService extends AbstractSoulyEngine
{
    protected string $code = 'E13';
    protected string $name = 'محرك المصنع الذاتي والـ Relay';
    protected string $bindingTarget = 'termux_bound';

    public function listRecent(int $limit = 30)
    {
        return RelayFactoryRun::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return RelayFactoryRun::create($data);
    }
}
