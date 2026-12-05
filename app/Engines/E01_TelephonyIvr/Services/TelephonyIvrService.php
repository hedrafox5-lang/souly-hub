<?php
namespace App\Engines\E01_TelephonyIvr\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\CallRecordingTranscript;
use App\Models\CallSession;
use App\Models\Contact;
use App\Models\IvrNode;
use App\Models\IvrTree;
use App\Models\MobileCommand;
use App\Models\MobileDevice;
use Illuminate\Support\Str;

class TelephonyIvrService extends AbstractSoulyEngine
{
    protected string $code = 'E01';
    protected string $name = 'محرك الاتصالات الصوتية والـ IVR';
    protected string $bindingTarget = 'apk';

    public function evaluateIncomingCall(string $callerNumber, ?int $deviceId = null): array
    {
        $device = $deviceId ? MobileDevice::find($deviceId) : MobileDevice::first();
        $contact = Contact::where('primary_phone', $callerNumber)->first();
        $tree = IvrTree::where('is_default', true)->where('status', 'active')->first()
            ?? IvrTree::where('status', 'active')->first();

        $isVip = $contact && (($contact->tier ?? '') === 'vip' || ($contact->is_vip ?? false));
        $decision = ($isVip && $tree && $tree->vip_bypass_enabled) ? 'BYPASS_VIP' : 'ANSWER_AND_IVR';
        $rootNode = $tree ? IvrNode::where('ivr_tree_id', $tree->id)->where('dtmf_key', 'root')->first() : null;

        $session = CallSession::create([
            'uuid' => (string) Str::uuid(),
            'device_id' => $device?->id ?? 1,
            'contact_id' => $contact?->id,
            'direction' => 'inbound',
            'phone_number' => $callerNumber,
            'ivr_tree_id' => $tree?->id,
            'current_node_id' => $rootNode?->id,
            'audio_mode' => 'speakerphone',
            'status' => $decision === 'BYPASS_VIP' ? 'ringing' : 'answered_ivr',
            'started_at' => now(),
            'duration_sec' => 0,
            'missed_recovery_sent' => false,
        ]);

        return [
            'call_uuid' => $session->uuid,
            'decision' => $decision,
            'audio_route' => 'SPEAKERPHONE',
            'record_call' => true,
            'caller_name' => $contact?->full_name ?? $callerNumber,
            'is_vip' => $isVip,
            'ivr_tree_id' => $tree?->id,
            'root_prompt' => $rootNode?->title ?? 'مرحباً بك في منظومة سولي، اضغط 1 للمبيعات أو 2 للدعم الفني أو 0 للتحدث مع هدرا.',
        ];
    }

    public function resolveNodeInput(string $callUuid, string $dtmfOrSpeech): array
    {
        $session = CallSession::where('uuid', $callUuid)->firstOrFail();
        $node = IvrNode::where('ivr_tree_id', $session->ivr_tree_id)
            ->where('dtmf_key', trim($dtmfOrSpeech))
            ->first();

        if (!$node) {
            return [
                'call_uuid' => $session->uuid,
                'action' => 'play_audio',
                'tts_text' => 'الاختيار غير صحيح، يرجى المحاولة مرة أخرى.',
            ];
        }

        $session->update([
            'current_node_id' => $node->id,
            'department_id' => $node->department_id,
        ]);

        return [
            'call_uuid' => $session->uuid,
            'node_id' => $node->id,
            'title' => $node->title,
            'action' => $node->action_type,
            'payload' => $node->action_payload_json ?? [],
        ];
    }

    public function enqueueCallCommand(int $deviceId, string $action, array $payload): MobileCommand
    {
        return MobileCommand::create([
            'uuid' => (string) Str::uuid(),
            'device_id' => $deviceId,
            'engine_code' => 'E01',
            'module_code' => 'M01',
            'requested_by_type' => 'user',
            'action' => $action,
            'payload_json' => $payload,
            'priority' => 9,
            'status' => 'queued',
        ]);
    }
}
