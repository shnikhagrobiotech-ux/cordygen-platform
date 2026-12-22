<?php
namespace Tests\Feature;
use App\Modules\Integrations\MockIntegrations;
use RuntimeException;
use Tests\TestCase;
class HealthAndMocksTest extends TestCase
{
    public function test_health_endpoint_responds(): void
    {
        $this->getJson('/api/v1/health')->assertJsonStructure(['status', 'app', 'env', 'checks']);
    }
    public function test_mock_adapters_are_flagged(): void
    {
        $this->assertTrue(MockIntegrations::razorpayOrder(199900)['mock']);
        $this->assertTrue(MockIntegrations::delhiveryServiceability('452001')['mock']);
        $this->assertTrue(MockIntegrations::whatsappTemplate('+910000000000', 'order_update')['mock']);
        $this->assertSame('000000', MockIntegrations::otp('local')['code']);
    }
    public function test_mocks_refuse_production(): void
    {
        $this->app['env'] = 'production';
        config(['integrations.mode' => 'mock']);
        $this->expectException(RuntimeException::class);
        MockIntegrations::razorpayOrder(100);
    }
}
