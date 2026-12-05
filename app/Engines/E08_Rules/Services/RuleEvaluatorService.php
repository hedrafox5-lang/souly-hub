<?php
namespace App\Engines\E08_Rules\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\AutomationRule;
use App\Models\HitlApproval;
use App\Models\RuleExecution;
use Illuminate\Support\Str;

class RuleEvaluatorService extends AbstractSoulyEngine
{
    protected string $code = 'E08';
    protected string $name = 'محرك القواعد الشامل IF/THEN/ELSE';
    protected string $bindingTarget = 'cloud';

    public function handleEvent(string $engineCode, string $eventName, array $payload, bool $dryRun = false): array
    {
        $rules = AutomationRule::matchingEvent($engineCode, $eventName)->get();
        $results = [];

        foreach ($rules as $rule) {
            $t0 = microtime(true);
            $matched = $this->evaluateConditions($rule->conditions_json ?? [], $payload);
            $actions = $matched ? ($rule->actions_json ?? []) : ($rule->else_actions_json ?? []);
            $status = $matched ? 'executed' : 'skipped';
            $hitl = null;

            if ($matched && !$dryRun && ($rule->requires_hitl ?? false)) {
                $hitl = HitlApproval::create([
                    'uuid' => (string) Str::uuid(),
                    'source_type' => 'rule',
                    'source_id' => $rule->id,
                    'title' => 'موافقة مطلوبة للقاعدة: ' . $rule->name,
                    'summary' => Str::limit(json_encode($payload, JSON_UNESCAPED_UNICODE), 200),
                    'payload_json' => $payload,
                    'status' => 'pending',
                ]);
                $status = 'awaiting_hitl';
            }

            $ms = max(1, (int) round((microtime(true) - $t0) * 1000));
            if (!$dryRun) {
                RuleExecution::create([
                    'rule_id' => $rule->id,
                    'event_payload_json' => $payload,
                    'matched' => $matched,
                    'hitl_approval_id' => $hitl?->id,
                    'status' => $status,
                    'duration_ms' => $ms,
                    'executed_at' => now(),
                ]);
            }

            $results[] = [
                'rule_id' => $rule->id,
                'rule_name' => $rule->name,
                'matched' => $matched,
                'status' => $status,
                'actions' => $actions,
                'dry_run' => $dryRun,
                'duration_ms' => $ms,
            ];
        }

        return $results;
    }

    private function evaluateConditions(array $conditions, array $payload): bool
    {
        if (empty($conditions)) return true;
        foreach ($conditions as $cond) {
            $field = $cond['field'] ?? null;
            $op = strtolower($cond['op'] ?? '==');
            $expected = $cond['value'] ?? null;
            $actual = data_get($payload, $field);
            $ok = match ($op) {
                '==', 'equals' => (string) $actual === (string) $expected,
                '!=', 'not_equals' => (string) $actual !== (string) $expected,
                'contains' => str_contains(mb_strtolower((string) $actual), mb_strtolower((string) $expected)),
                '>=' => (float) $actual >= (float) $expected,
                '<=' => (float) $actual <= (float) $expected,
                '>' => (float) $actual > (float) $expected,
                '<' => (float) $actual < (float) $expected,
                default => false,
            };
            if (!$ok) return false;
        }
        return true;
    }
}
