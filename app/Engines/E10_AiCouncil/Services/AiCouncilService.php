<?php
namespace App\Engines\E10_AiCouncil\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\AiAgent;

class AiCouncilService extends AbstractSoulyEngine
{
    protected string $code = 'E10';
    protected string $name = 'محرك الوكلاء والمجلس الخماسي';
    protected string $bindingTarget = 'cloud_only';

    public function listRecent(int $limit = 30)
    {
        return AiAgent::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return AiAgent::create($data);
    }
}
