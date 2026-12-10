<?php

namespace Tests\Services;

use Courier\Client;
use Courier\Core\Util;
use Courier\Notifications\NotificationContentMutationResponse;
use Courier\Notifications\NotificationListResponse;
use Courier\Notifications\NotificationMetricsResponse;
use Courier\Notifications\NotificationTemplateResponse;
use Courier\Notifications\NotificationTemplateState;
use Courier\Notifications\NotificationTemplateVersionListResponse;
use Courier\TextStyle;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use Tests\UnsupportedMockTests;

/**
 * @internal
 */
#[CoversNothing]
final class NotificationsTest extends TestCase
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
    public function testCreate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->create(
            notification: [
                'brand' => ['id' => 'bnd_01kx4mrd0pfzw8wt7pn7p2fzag'],
                'content' => [
                    'elements' => [['type' => 'channel']], 'version' => '2022-01-01',
                ],
                'name' => 'Welcome Email',
                'routing' => ['strategyID' => 'rs_01kx4h2jdafq8bk9amzvy6hbv0'],
                'subscription' => ['topicID' => 'pt_01kx4h2jdafq8bk9a26x0kvd1t'],
                'tags' => ['onboarding', 'welcome'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationTemplateResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->create(
            notification: [
                'brand' => ['id' => 'bnd_01kx4mrd0pfzw8wt7pn7p2fzag'],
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
                                    'loop' => 'loop',
                                    'ref' => 'ref',
                                    'title' => 'Welcome!',
                                    'type' => 'meta',
                                ],
                                [
                                    'channels' => ['string'],
                                    'if' => 'if',
                                    'loop' => 'loop',
                                    'ref' => 'ref',
                                    'align' => 'left',
                                    'backgroundColor' => 'background_color',
                                    'borderColor' => 'border_color',
                                    'borderSize' => 'border_size',
                                    'content' => 'Hello {{data.name}}.',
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
                ],
                'name' => 'Welcome Email',
                'routing' => ['strategyID' => 'rs_01kx4h2jdafq8bk9amzvy6hbv0'],
                'subscription' => ['topicID' => 'pt_01kx4h2jdafq8bk9a26x0kvd1t'],
                'tags' => ['onboarding', 'welcome'],
                'email' => [
                    'bcc' => ['string'],
                    'cc' => ['string'],
                    'from' => 'from',
                    'replyTo' => 'reply_to',
                ],
                'alias' => 'welcome',
            ],
            state: 'DRAFT',
            idempotencyKey: 'order-ORD-456-user-123',
            xIdempotencyExpiration: '604800',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationTemplateResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->retrieve('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationTemplateResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->list();

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationListResponse::class, $result);
    }

    #[Test]
    public function testArchive(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->archive('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testGetMetrics(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->getMetrics('x');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationMetricsResponse::class, $result);
    }

    #[Test]
    public function testListVersions(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->listVersions('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationTemplateVersionListResponse::class,
            $result
        );
    }

    #[Test]
    public function testPublish(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->publish('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testPutContent(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->putContent(
            'id',
            content: [
                'elements' => [['type' => 'channel']], 'version' => '2022-01-01',
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationContentMutationResponse::class,
            $result
        );
    }

    #[Test]
    public function testPutContentWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->putContent(
            'id',
            content: [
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
                                'loop' => 'loop',
                                'ref' => 'ref',
                                'title' => 'Welcome!',
                                'type' => 'meta',
                            ],
                            [
                                'channels' => ['string'],
                                'if' => 'if',
                                'loop' => 'loop',
                                'ref' => 'ref',
                                'align' => 'left',
                                'backgroundColor' => 'background_color',
                                'borderColor' => 'border_color',
                                'borderSize' => 'border_size',
                                'content' => 'Hello {{data.name}}.',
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
            ],
            state: NotificationTemplateState::DRAFT,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationContentMutationResponse::class,
            $result
        );
    }

    #[Test]
    public function testPutElement(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->putElement(
            'elementId',
            id: 'id',
            type: 'text'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationContentMutationResponse::class,
            $result
        );
    }

    #[Test]
    public function testPutElementWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->putElement(
            'elementId',
            id: 'id',
            type: 'text',
            channels: ['string'],
            data: ['content' => 'bar'],
            if: 'if',
            loop: 'loop',
            ref: 'ref',
            state: NotificationTemplateState::DRAFT,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationContentMutationResponse::class,
            $result
        );
    }

    #[Test]
    public function testPutLocale(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->putLocale(
            'localeId',
            id: 'id',
            elements: [['id' => 'elem_1'], ['id' => 'elem_2']]
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationContentMutationResponse::class,
            $result
        );
    }

    #[Test]
    public function testPutLocaleWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->putLocale(
            'localeId',
            id: 'id',
            elements: [
                [
                    'id' => 'elem_1',
                    'content' => 'Hola {{data.name}}.',
                    'elements' => [['foo' => 'bar']],
                    'href' => 'href',
                    'raw' => ['foo' => 'bar'],
                    'src' => 'src',
                    'title' => 'title',
                ],
                [
                    'id' => 'elem_2',
                    'content' => 'content',
                    'elements' => [['foo' => 'bar']],
                    'href' => 'href',
                    'raw' => ['foo' => 'bar'],
                    'src' => 'src',
                    'title' => 'Bienvenido!',
                ],
            ],
            state: NotificationTemplateState::DRAFT,
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationContentMutationResponse::class,
            $result
        );
    }

    #[Test]
    public function testReplace(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->replace(
            'id',
            notification: [
                'brand' => ['id' => 'id'],
                'content' => [
                    'elements' => [['type' => 'channel']], 'version' => '2022-01-01',
                ],
                'name' => 'Updated Name',
                'routing' => ['strategyID' => 'strategy_id'],
                'subscription' => ['topicID' => 'topic_id'],
                'tags' => ['updated'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationTemplateResponse::class, $result);
    }

    #[Test]
    public function testReplaceWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->replace(
            'id',
            notification: [
                'brand' => ['id' => 'id'],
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
                                    'loop' => 'loop',
                                    'ref' => 'ref',
                                    'title' => 'Updated',
                                    'type' => 'meta',
                                ],
                                [
                                    'channels' => ['string'],
                                    'if' => 'if',
                                    'loop' => 'loop',
                                    'ref' => 'ref',
                                    'align' => 'left',
                                    'backgroundColor' => 'background_color',
                                    'borderColor' => 'border_color',
                                    'borderSize' => 'border_size',
                                    'content' => 'Updated content.',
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
                ],
                'name' => 'Updated Name',
                'routing' => ['strategyID' => 'strategy_id'],
                'subscription' => ['topicID' => 'topic_id'],
                'tags' => ['updated'],
                'email' => [
                    'bcc' => ['string'],
                    'cc' => ['string'],
                    'from' => 'from',
                    'replyTo' => 'reply_to',
                ],
                'alias' => 'alias',
            ],
            state: 'PUBLISHED',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationTemplateResponse::class, $result);
    }

    #[Test]
    public function testRetrieveContent(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->notifications->retrieveContent('id');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNotNull($result);
    }
}
