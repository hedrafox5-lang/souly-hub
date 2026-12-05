<?php
namespace App\Engines\E14_SecurityBackup\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\AuditLog;

class SecurityBackupService extends AbstractSoulyEngine
{
    protected string $code = 'E14';
    protected string $name = 'محرك الأمان والتدقيق والنسخ الاحتياطي';
    protected string $bindingTarget = 'cloud_only';

    public function listRecent(int $limit = 30)
    {
        return AuditLog::orderByDesc('id')->limit($limit)->get();
    }

    public function createRecord(array $data)
    {
        return AuditLog::create($data);
    }
}
