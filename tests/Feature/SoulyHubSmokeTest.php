<?php
namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SoulyHubSmokeTest extends TestCase
{
    use RefreshDatabase;

    public function test_health_matrix_and_ivr_incoming_api(): void
    {
        $this->seed();
        $this->getJson('/api/v1/health/matrix')->assertStatus(200)->assertJsonStructure(['engines', 'modules']);
        $this->postJson('/api/v1/mobile/calls/incoming', ['callerNumber' => '+201277876006'])
            ->assertStatus(200)
            ->assertJsonStructure(['call_uuid', 'decision', 'audio_route']);
    }

    public function test_egyptian_sms_otp_and_finance_parser(): void
    {
        $this->seed();
        $res = $this->postJson('/api/v1/sms/incoming', [
            'sender' => 'VodafoneCash',
            'body' => 'تم استلام مبلغ 250.50 جنيه من احمد، رصيدك الحالي 1500.00 جنيه. كود التحقق 849201',
        ]);
        $res->assertStatus(201);
        $this->assertEquals('849201', $res->json('parsed.otp'));
    }
}
