<?php
namespace App\Engines\E02_SmsFinance\Services;

use App\Engines\AbstractSoulyEngine;
use App\Models\FinanceTransaction;
use App\Models\MobileDevice;
use App\Models\SmsMessage;
use Illuminate\Support\Str;

class SmsFinanceService extends AbstractSoulyEngine
{
    protected string $code = 'E02';
    protected string $name = 'محرك SMS والـ OTP والتحليل المالي';
    protected string $bindingTarget = 'apk';

    public function parseAndStore(array $data): array
    {
        $body = (string) ($data['body'] ?? '');
        $sender = (string) ($data['sender'] ?? ($data['phone_number'] ?? 'Unknown'));
        $deviceId = $data['device_id'] ?? (MobileDevice::first()?->id ?? 1);

        $otp = null;
        if (preg_match('/(?:code|otp|كود|رمز|تحقق|تفعيل)[^0-9]{0,20}(\d{4,8})/iu', $body, $m)
            || preg_match('/\b(\d{6})\b/', $body, $m)) {
            $otp = $m[1];
        }

        $isFinancial = (bool) preg_match('/(vodafone\s*cash|فودافون\s*كاش|instapay|انستاباي|إنستاباي|تم\s*تحويل|تم\s*استلام|تم\s*خصم|رصيدك|EGP|جنيه|ج\.م)/iu', $body);
        $amount = null;
        $balance = null;
        $txType = 'expense';

        if ($isFinancial) {
            if (preg_match('/(\d+(?:[.,]\d{1,2})?)\s*(?:EGP|LE|جنيه|ج\.م)/iu', $body, $am)) {
                $amount = (float) str_replace(',', '', $am[1]);
            }
            if (preg_match('/(?:رصيدك|الرصيد|balance)[^0-9]{0,15}(\d+(?:[.,]\d{1,2})?)/iu', $body, $bm)) {
                $balance = (float) str_replace(',', '', $bm[1]);
            }
            if (preg_match('/(استلام|إيداع|تم\s*إضافة|received|credited|وارد)/iu', $body)) {
                $txType = 'income';
            }
        }

        $sms = SmsMessage::create([
            'device_id' => $deviceId,
            'direction' => ($data['direction'] ?? 'in') === 'out' ? 'out' : 'in',
            'phone_number' => Str::limit($sender, 32, ''),
            'body' => $body,
            'is_otp' => $otp !== null,
            'otp_code' => $otp,
            'is_financial' => $isFinancial,
            'parsed_finance_json' => $isFinancial ? ['amount' => $amount, 'balance' => $balance, 'type' => $txType] : null,
            'received_at' => now(),
        ]);

        $tx = null;
        if ($isFinancial && $amount !== null) {
            $tx = FinanceTransaction::create([
                'uuid' => (string) Str::uuid(),
                'sms_message_id' => $sms->id,
                'type' => $txType,
                'amount' => $amount,
                'currency' => 'EGP',
                'category' => 'auto_sms_parsed',
                'wallet_or_bank' => Str::limit($sender, 64, ''),
                'balance_after' => $balance,
                'occurred_at' => now(),
            ]);
        }

        return ['sms' => $sms, 'otp' => $otp, 'transaction' => $tx];
    }
}
