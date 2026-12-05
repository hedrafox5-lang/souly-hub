<?php
namespace App\Engines;

use App\Contracts\EngineInterface;
use App\Models\CapabilityHealthStatus;

abstract class AbstractSoulyEngine implements EngineInterface
{
    protected string $code;
    protected string $name;
    protected string $bindingTarget = 'cloud';

    protected function normalizeBinding(): string
    {
        return match ($this->bindingTarget) {
            'apk_bound', 'apk' => 'apk',
            'termux_bound', 'termux' => 'termux',
            default => 'cloud',
        };
    }

    public function getCode(): string
    {
        return $this->code;
    }

    public function isEnabled(): bool
    {
        $row = CapabilityHealthStatus::where('code', $this->code)->first();
        return $row ? ((bool) $row->is_enabled && $row->status !== 'disabled') : true;
    }

    public function getHealth(): array
    {
        $row = CapabilityHealthStatus::firstOrCreate(
            ['code' => $this->code],
            [
                'scope_type' => 'engine',
                'name' => $this->name,
                'binding_type' => $this->normalizeBinding(),
                'status' => 'online',
                'latency_ms' => 18,
                'last_ping_at' => now(),
                'is_enabled' => true,
            ]
        );
        $status = $row->status ?? 'online';
        $colorMap = ['online' => 'bg-success', 'degraded' => 'bg-warning', 'offline' => 'bg-danger', 'disabled' => 'bg-secondary'];
        $badgeMap = [
            'apk' => '<span class="badge bg-success">APK Bound</span>',
            'termux' => '<span class="badge bg-warning text-dark">Termux Bound</span>',
            'cloud' => '<span class="badge bg-info text-dark">Cloud Only</span>',
        ];
        return [
            'code' => $row->code,
            'name' => $row->name,
            'status' => $status,
            'status_label' => strtoupper($status),
            'status_color_class' => $colorMap[$status] ?? 'bg-secondary',
            'binding_type' => $row->binding_type,
            'binding_badge_html' => $badgeMap[$row->binding_type] ?? '<span class="badge bg-info text-dark">Cloud Only</span>',
            'latency_ms' => (int) ($row->latency_ms ?? 15),
            'last_pulse_human' => $row->last_ping_at ? $row->last_ping_at->diffForHumans() : 'الآن',
            'enabled' => (bool) $row->is_enabled && $status !== 'disabled',
        ];
    }

    public function ping(): array
    {
        $t0 = microtime(true);
        $row = CapabilityHealthStatus::firstOrCreate(
            ['code' => $this->code],
            ['scope_type' => 'engine', 'name' => $this->name, 'binding_type' => $this->normalizeBinding(), 'status' => 'online', 'is_enabled' => true]
        );
        $ms = max(1, (int) round((microtime(true) - $t0) * 1000));
        if ($row->status !== 'disabled') {
            $row->update(['latency_ms' => $ms, 'last_ping_at' => now(), 'status' => 'online']);
        }
        return $this->getHealth();
    }
}
