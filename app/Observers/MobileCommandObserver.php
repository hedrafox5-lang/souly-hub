<?php
namespace App\Observers;

use App\Models\AuditLog;
use App\Models\CapabilityHealthStatus;
use App\Models\MobileCommand;

class MobileCommandObserver
{
    public function created(MobileCommand $command): void
    {
        AuditLog::create([
            'actor_type' => 'agent',
            'actor_id' => 0,
            'module_code' => $command->module_code ?? 'M07',
            'engine_code' => $command->engine_code ?? 'E07',
            'action' => 'mobile_command.enqueued',
            'entity_type' => 'mobile_commands',
            'entity_id' => $command->id,
            'new_values_json' => ['action' => $command->action, 'status' => $command->status],
        ]);
    }

    public function updated(MobileCommand $command): void
    {
        if ($command->wasChanged('status') && !empty($command->engine_code)) {
            CapabilityHealthStatus::where('code', $command->engine_code)->update([
                'last_ping_at' => now(),
                'status' => $command->status === 'failed' ? 'degraded' : 'online',
            ]);
        }
    }
}
