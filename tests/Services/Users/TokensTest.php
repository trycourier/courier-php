<?php

namespace Tests\Services\Users;

use Courier\Client;
use Courier\Core\Util;
use Courier\Users\Tokens\TokenGetResponse;
use Courier\Users\Tokens\TokenListResponse;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class TokensTest extends TestCase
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
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->retrieve(
            'token',
            userID: 'user_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TokenGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->retrieve(
            'token',
            userID: 'user_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TokenGetResponse::class, $result);
    }

    #[Test]
    public function testUpdate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->update(
            'token',
            userID: 'user_id',
            patch: [['op' => 'replace', 'path' => '/expiry_date']],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testUpdateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->update(
            'token',
            userID: 'user_id',
            patch: [
                [
                    'op' => 'replace',
                    'path' => '/expiry_date',
                    'value' => '2024-12-31T00:00:00.000Z',
                ],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->list('user_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TokenListResponse::class, $result);
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->delete('token', userID: 'user_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->delete('token', userID: 'user_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testAddMultiple(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->addMultiple(
            'user_id',
            tokens: [['token' => 'token', 'providerKey' => 'firebase-fcm']]
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testAddMultipleWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->addMultiple(
            'user_id',
            tokens: [
                [
                    'token' => 'token',
                    'providerKey' => 'firebase-fcm',
                    'device' => [
                        'adID' => 'ad_id',
                        'appID' => 'app_id',
                        'deviceID' => 'device_id',
                        'manufacturer' => 'manufacturer',
                        'model' => 'model',
                        'platform' => 'platform',
                    ],
                    'expiryDate' => 'string',
                    'properties' => (object) [],
                    'tracking' => [
                        'ip' => 'ip',
                        'lat' => 'lat',
                        'long' => 'long',
                        'osVersion' => 'os_version',
                    ],
                ],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testAddSingle(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->addSingle(
            'token',
            userID: 'user_id',
            providerKey: 'firebase-fcm'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testAddSingleWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->users->tokens->addSingle(
            'token',
            userID: 'user_id',
            providerKey: 'firebase-fcm',
            device: [
                'adID' => 'ad_id',
                'appID' => 'com.example.app',
                'deviceID' => 'device_id',
                'manufacturer' => 'manufacturer',
                'model' => 'model',
                'platform' => 'platform',
            ],
            expiryDate: 'string',
            properties: (object) [],
            tracking: [
                'ip' => 'ip',
                'lat' => 'lat',
                'long' => 'long',
                'osVersion' => 'os_version',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }
}
