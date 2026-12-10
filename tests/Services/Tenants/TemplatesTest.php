<?php

namespace Tests\Services\Tenants;

use Courier\Client;
use Courier\Core\Util;
use Courier\Tenants\BaseTemplateTenantAssociation;
use Courier\Tenants\PostTenantTemplatePublishResponse;
use Courier\Tenants\PutTenantTemplateResponse;
use Courier\Tenants\Templates\TemplateListResponse;
use Courier\TextStyle;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class TemplatesTest extends TestCase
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

        $result = $this->client->tenants->templates->retrieve(
            'template_id',
            tenantID: 'tenant_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BaseTemplateTenantAssociation::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->retrieve(
            'template_id',
            tenantID: 'tenant_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(BaseTemplateTenantAssociation::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->list('tenant_id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(TemplateListResponse::class, $result);
    }

    #[Test]
    public function testDelete(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->delete(
            'template_id',
            tenantID: 'tenant_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testDeleteWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->delete(
            'template_id',
            tenantID: 'tenant_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testPublish(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->publish(
            'template_id',
            tenantID: 'tenant_id'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PostTenantTemplatePublishResponse::class, $result);
    }

    #[Test]
    public function testPublishWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->publish(
            'template_id',
            tenantID: 'tenant_id',
            version: 'latest'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PostTenantTemplatePublishResponse::class, $result);
    }

    #[Test]
    public function testReplace(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->replace(
            'template_id',
            tenantID: 'tenant_id',
            template: [
                'content' => [
                    'elements' => [['type' => 'channel']], 'version' => '2022-01-01',
                ],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PutTenantTemplateResponse::class, $result);
    }

    #[Test]
    public function testReplaceWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->tenants->templates->replace(
            'template_id',
            tenantID: 'tenant_id',
            template: [
                'content' => [
                    'elements' => [
                        [
                            'channels' => ['string'],
                            'if' => 'if',
                            'loop' => 'loop',
                            'ref' => 'ref',
                            'channel' => 'email',
                            'elements' => [
                                [
                                    'channels' => ['string'],
                                    'if' => 'if',
                                    'loop' => 'loop',
                                    'ref' => 'ref',
                                    'align' => 'left',
                                    'backgroundColor' => 'background_color',
                                    'borderColor' => 'border_color',
                                    'borderSize' => 'border_size',
                                    'content' => 'Hello {{name}}',
                                    'elements' => [
                                        [
                                            'type' => 'string',
                                            'altText' => 'alt_text',
                                            'backgroundColor' => 'background_color',
                                            'bold' => true,
                                            'color' => 'color',
                                            'content' => 'content',
                                            'disableTracking' => true,
                                            'fontSize' => 'font_size',
                                            'highlight' => 'highlight',
                                            'href' => 'href',
                                            'italic' => true,
                                            'src' => 'src',
                                            'strikethrough' => true,
                                            'underline' => true,
                                            'width' => 'width',
                                        ],
                                    ],
                                    'fontSize' => 'font_size',
                                    'format' => 'markdown',
                                    'lineHeight' => 'line_height',
                                    'locales' => [
                                        'foo' => [
                                            'content' => 'content',
                                            'elements' => [['foo' => 'bar']],
                                            'href' => 'href',
                                            'raw' => ['foo' => 'bar'],
                                            'src' => 'src',
                                            'title' => 'title',
                                        ],
                                    ],
                                    'padding' => 'padding',
                                    'textStyle' => TextStyle::TEXT,
                                    'type' => 'text',
                                ],
                            ],
                            'fontFamily' => 'font_family',
                            'fontSize' => 'font_size',
                            'lineHeight' => 'line_height',
                            'locales' => [
                                'foo' => [
                                    'content' => 'content',
                                    'elements' => [['foo' => 'bar']],
                                    'href' => 'href',
                                    'raw' => ['foo' => 'bar'],
                                    'src' => 'src',
                                    'title' => 'title',
                                ],
                            ],
                            'padding' => 'padding',
                            'raw' => ['foo' => 'bar'],
                            'type' => 'channel',
                        ],
                    ],
                    'version' => '2022-01-01',
                    'scope' => 'default',
                ],
                'channels' => [
                    'foo' => [
                        'brandID' => 'brand_id',
                        'if' => 'if',
                        'metadata' => [
                            'utm' => [
                                'campaign' => 'campaign',
                                'content' => 'content',
                                'medium' => 'medium',
                                'source' => 'source',
                                'term' => 'term',
                            ],
                        ],
                        'override' => ['foo' => 'bar'],
                        'providers' => ['string'],
                        'routingMethod' => 'all',
                        'timeouts' => ['channel' => 0, 'provider' => 0],
                    ],
                ],
                'providers' => [
                    'foo' => [
                        'if' => 'if',
                        'metadata' => [
                            'utm' => [
                                'campaign' => 'campaign',
                                'content' => 'content',
                                'medium' => 'medium',
                                'source' => 'source',
                                'term' => 'term',
                            ],
                        ],
                        'override' => ['foo' => 'bar'],
                        'timeouts' => 0,
                    ],
                ],
                'routing' => ['channels' => ['email'], 'method' => 'single'],
            ],
            published: true,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(PutTenantTemplateResponse::class, $result);
    }
}
