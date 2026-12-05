<?php
namespace App\Http\Controllers\Api;

use App\Engines\E01_TelephonyIvr\Services\TelephonyIvrService;
use App\Engines\E02_SmsFinance\Services\SmsFinanceService;
use App\Engines\E08_Rules\Services\RuleEvaluatorService;
use App\Models\CapabilityHealthStatus;
use App\Models\CapturedNotification;
use App\Models\HitlApproval;
use App\Models\MobileCommand;
use App\Models\MobileDevice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller;
use Illuminate\Support\Str;

class MobileGatewayApiController extends Controller
{
    public function heartbeat(Request $request): JsonResponse
    {
        $device = MobileDevice::firstOrCreate(
            ['model' => 'OPPO A5s'],
            [
                'uuid' => (string) Str::uuid(),
                'name' => 'OPPO A5s (Hedra)',
                'android_version' => '8.1.0',
                'api_level' => 27,
                'api_token_hash' => hash('sha256', 'souly-hands-default'),
                'battery_pct' => 85,
                'ram_free_mb' => 1200,
                'storage_free_mb' => 8000,
                'status' => 'online',
            ]
        );
        $device->update([
            'battery_pct' => (int) $request->input('battery_level', $device->battery_pct),
            'ram_free_mb' => (int) $request->input('ram_free_mb', $device->ram_free_mb),
            'storage_free_mb' => (int) $request->input('storage_free_mb', $device->storage_free_mb),
            'status' => 'online',
            'last_heartbeat_at' => now(),
        ]);

        foreach ((array) $request->input('capabilities', []) as $code => $status) {
            CapabilityHealthStatus::where('code', $code)->update([
                'status' => in_array($status, ['online', 'degraded', 'offline', 'disabled']) ? $status : 'online',
                'last_ping_at' => now(),
            ]);
        }

        return response()->json([
            'status' => 'ok',
            'server_time' => now()->toIso8601String(),
            'pending_commands' => MobileCommand::where('device_id', $device->id)
                ->where('status', 'queued')
                ->orderByDesc('priority')
                ->limit(10)
                ->get(),
        ]);
    }

    public function incomingCall(Request $request, TelephonyIvrService $ivr): JsonResponse
    {
        $caller = (string) $request->input('callerNumber', $request->input('caller_number', 'Unknown'));
        return response()->json($ivr->evaluateIncomingCall($caller, $request->input('device_id')));
    }

    public function callInput(string $uuid, Request $request, TelephonyIvrService $ivr): JsonResponse
    {
        $input = (string) $request->input('dtmf', $request->input('speech', ''));
        return response()->json($ivr->resolveNodeInput($uuid, $input));
    }

    public function incomingSms(Request $request, SmsFinanceService $sms, RuleEvaluatorService $rules): JsonResponse
    {
        $parsed = $sms->parseAndStore($request->all());
        $ruleResults = $rules->handleEvent('E02', 'sms_received', $request->all());
        return response()->json(['status' => 'ok', 'parsed' => $parsed, 'rules' => $ruleResults], 201);
    }

    public function notificationListener(Request $request, RuleEvaluatorService $rules): JsonResponse
    {
        $device = MobileDevice::first();
        $notif = CapturedNotification::create([
            'device_id' => $device?->id ?? 1,
            'package_name' => $request->input('package_name', 'unknown'),
            'app_name' => $request->input('app_name', $request->input('package_name', 'App')),
            'title' => $request->input('title'),
            'body' => $request->input('content', $request->input('body', '')),
            'is_deleted_by_sender' => (bool) $request->input('is_deleted_recovered', false),
            'captured_at' => now(),
        ]);
        $ruleResults = $rules->handleEvent('E03', 'notification_received', $request->all());
        return response()->json(['status' => 'ok', 'notification' => $notif, 'rules' => $ruleResults], 201);
    }

    public function enqueueCommand(Request $request): JsonResponse
    {
        $device = MobileDevice::first();
        $cmd = MobileCommand::create([
            'uuid' => (string) Str::uuid(),
            'device_id' => $request->input('device_id', $device?->id ?? 1),
            'engine_code' => $request->input('engine_code', 'E07'),
            'module_code' => $request->input('module_code', 'M07'),
            'requested_by_type' => $request->input('requested_by_type', 'user'),
            'action' => $request->input('action', $request->input('command_type', 'ping')),
            'payload_json' => $request->input('payload', []),
            'priority' => (int) $request->input('priority', 5),
            'status' => 'queued',
        ]);
        return response()->json(['status' => 'queued', 'command' => $cmd], 201);
    }

    public function commandResponse(string $id, Request $request): JsonResponse
    {
        $cmd = MobileCommand::where('id', $id)->orWhere('uuid', $id)->firstOrFail();
        $cmd->update([
            'status' => in_array($request->input('status'), ['done', 'failed', 'running', 'timeout']) ? $request->input('status') : 'done',
            'result_json' => $request->input('result', []),
            'completed_at' => now(),
        ]);
        return response()->json(['status' => 'ok', 'command' => $cmd]);
    }

    public function latestApk(): JsonResponse
    {
        return response()->json([
            'versionCode' => 200,
            'versionName' => '2.0.0',
            'apkUrl' => url('/releases/souly-hands-v2.0.0.apk'),
            'sha256' => '',
        ]);
    }

    public function engineStatus(string $code): JsonResponse
    {
        $row = CapabilityHealthStatus::where('code', strtoupper($code))->firstOrFail();
        $colorMap = ['online' => 'bg-success', 'degraded' => 'bg-warning', 'offline' => 'bg-danger', 'disabled' => 'bg-secondary'];
        $badgeMap = [
            'apk' => '<span class="badge bg-success">APK Bound</span>',
            'termux' => '<span class="badge bg-warning text-dark">Termux Bound</span>',
            'cloud' => '<span class="badge bg-info text-dark">Cloud Only</span>',
        ];
        return response()->json([
            'code' => $row->code,
            'name' => $row->name,
            'status' => $row->status,
            'status_label' => strtoupper($row->status),
            'status_color_class' => $colorMap[$row->status] ?? 'bg-secondary',
            'latency_ms' => (int) ($row->latency_ms ?? 15),
            'last_pulse_human' => $row->last_ping_at ? $row->last_ping_at->diffForHumans() : 'الآن',
            'binding_badge_html' => $badgeMap[$row->binding_type] ?? '<span class="badge bg-info text-dark">Cloud Only</span>',
        ]);
    }

    public function toggleEngine(Request $request): JsonResponse
    {
        $code = strtoupper((string) $request->input('code'));
        $enabled = filter_var($request->input('enabled'), FILTER_VALIDATE_BOOLEAN);
        $row = CapabilityHealthStatus::where('code', $code)->firstOrFail();
        $row->update(['status' => $enabled ? 'online' : 'disabled', 'is_enabled' => $enabled, 'last_ping_at' => now()]);
        return response()->json(['status' => 'ok', 'code' => $code, 'new_status' => $row->status]);
    }

    public function healthMatrix(): JsonResponse
    {
        return response()->json([
            'engines' => CapabilityHealthStatus::where('scope_type', 'engine')->orderBy('code')->get(),
            'modules' => CapabilityHealthStatus::where('scope_type', 'module')->orderBy('code')->get(),
            'device' => MobileDevice::first(),
            'pending_hitl' => HitlApproval::where('status', 'pending')->count(),
        ]);
    }

    public function decideHitl(string $uuid, Request $request): JsonResponse
    {
        $hitl = HitlApproval::where('uuid', $uuid)->orWhere('id', $uuid)->firstOrFail();
        $decision = $request->input('decision', 'approved');
        $hitl->update([
            'status' => in_array($decision, ['approved', 'rejected']) ? $decision : 'approved',
            'decided_at' => now(),
        ]);
        return response()->json(['status' => 'ok', 'hitl' => $hitl]);
    }
}
