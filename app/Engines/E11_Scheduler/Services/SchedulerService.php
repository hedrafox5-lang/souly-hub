<?php
namespace App\Engines\E11_Scheduler\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\Task;

class SchedulerService extends AbstractSoulyEngine
{
    protected string $code = 'E11';
    protected string $name = 'محرك الجدولة والطوابير';
    protected string $bindingTarget = 'cloud_only';

    public function listRecent(int $limit = 30)
    {
        return Task::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return Task::create($data);
    }
}
