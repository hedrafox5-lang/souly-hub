<?php
namespace App\Engines\E09_Omnichannel\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\WaConversation;

class OmnichannelService extends AbstractSoulyEngine
{
    protected string $code = 'E09';
    protected string $name = 'محرك التواصل متعدد القنوات';
    protected string $bindingTarget = 'termux_bound';

    public function listRecent(int $limit = 30)
    {
        return WaConversation::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return WaConversation::create($data);
    }
}
