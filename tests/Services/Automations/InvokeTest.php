<?php

namespace Tests\Services\Automations;

use Courier\Automations\AutomationInvokeResponse;
use Courier\Client;
use Courier\Core\Util;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class InvokeTest extends TestCase
{
    protected Client $client;

    protected function setUp(): void
    {
        parent::setUp();

        $testUrl = Util::getenv('TEST_API_BASE_URL') ?: 'http://127.0.0.1:4010';
        $client = new Client(apiKey: 'My API Key', baseUrl: $testUrl);

        $this->client = $client;
    }

    #[Test]
    public function testInvokeAdHoc(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->automations->invoke->invokeAdHoc(
            automation: ['steps' => [['action' => 'delay'], ['action' => 'send']]]
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AutomationInvokeResponse::class, $result);
    }

    #[Test]
    public function testInvokeAdHocWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->automations->invoke->invokeAdHoc(
            automation: [
                'steps' => [
                    [
                        'action' => 'delay',
                        'duration' => 'duration',
                        'if' => 'if',
                        'ref' => 'ref',
                        'until' => '20240408T080910.123',
                    ],
                    [
                        'action' => 'send',
                        'brand' => 'brand',
                        'data' => ['foo' => 'bar'],
                        'idempotencyExpiry' => 'idempotency_expiry',
                        'idempotencyKey' => 'idempotency_key',
                        'if' => 'if',
                        'override' => ['foo' => 'bar'],
                        'profile' => ['foo' => 'bar'],
                        'recipient' => 'recipient',
                        'ref' => 'ref',
                        'template' => '64TP5HKPFTM8VTK1Y75SJDQX9JK0',
                    ],
                ],
                'cancelationToken' => 'delay-send--user-yes--abc-123',
            ],
            brand: 'brand',
            data: ['name' => 'bar'],
            profile: ['tenant_id' => 'bar'],
            recipient: 'user-yes',
            template: 'template',
            idempotencyKey: 'order-ORD-456-user-123',
            xIdempotencyExpiration: '1785312000',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AutomationInvokeResponse::class, $result);
    }

    #[Test]
    public function testInvokeByTemplate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->automations->invoke->invokeByTemplate(
            'templateId',
            recipient: 'user_abc'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AutomationInvokeResponse::class, $result);
    }

    #[Test]
    public function testInvokeByTemplateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->automations->invoke->invokeByTemplate(
            'templateId',
            recipient: 'user_abc',
            brand: 'brand',
            data: ['orderId' => 'bar'],
            profile: ['email' => 'bar'],
            template: 'template',
            idempotencyKey: 'order-ORD-456-user-123',
            xIdempotencyExpiration: '1785312000',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(AutomationInvokeResponse::class, $result);
    }
}
