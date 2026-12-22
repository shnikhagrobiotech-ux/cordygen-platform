<?php
namespace App\Modules\Integrations;
use RuntimeException;
/** Local-only mock adapters. Refuse to run in production. */
final class MockIntegrations
{
    public static function guard(): void
    {
        if (app()->environment('production') && config('integrations.mode') === 'mock') {
            throw new RuntimeException('Mock integrations must never run in production.');
        }
    }
    public static function razorpayOrder(int $amountPaise): array
    { self::guard(); return ['mock' => true, 'provider' => 'razorpay', 'id' => 'order_mock_'.uniqid(), 'amount' => $amountPaise, 'currency' => 'INR', 'status' => 'created']; }
    public static function delhiveryServiceability(string $pincode): array
    { self::guard(); return ['mock' => true, 'provider' => 'delhivery', 'pincode' => $pincode, 'serviceable' => true, 'cod' => true]; }
    public static function whatsappTemplate(string $to, string $template): array
    { self::guard(); return ['mock' => true, 'provider' => 'whatsapp', 'to' => $to, 'template' => $template, 'status' => 'queued_mock']; }
    public static function otp(string $destination): array
    { self::guard(); return ['mock' => true, 'destination' => $destination, 'code' => '000000', 'note' => 'local sandbox only']; }
    public static function verifyOtp(string $destination, string $code): bool
    { self::guard(); return $code === '000000'; }
}
