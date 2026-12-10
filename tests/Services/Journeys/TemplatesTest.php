<?php

namespace Tests\Services\Journeys;

use Courier\Client;
use Courier\Core\Util;
use Courier\Journeys\JourneyTemplateGetResponse;
use Courier\Journeys\JourneyTemplateListResponse;
use Courier\Notifications\NotificationContentGetResponse;
use Courier\Notifications\NotificationContentMutationResponse;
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
    public function testCreate(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->create(
            'x',
            channel: 'email',
            notification: [
                'brand' => ['id' => 'id'],
                'content' => [
                    'elements' => [['type' => 'channel']], 'version' => '2022-01-01',
                ],
                'name' => 'Welcome email',
                'subscription' => ['topicID' => 'topic_id'],
                'tags' => ['string'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateGetResponse::class, $result);
    }

    #[Test]
    public function testCreateWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->create(
            'x',
            channel: 'email',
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
                                    'if' => 'if',
                                    'loop' => 'loop',
                                    'ref' => 'ref',
                                    'align' => 'left',
                                    'backgroundColor' => 'background_color',
                                    'borderColor' => 'border_color',
                                    'borderSize' => 'border_size',
                                    'content' => 'Welcome!',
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
                'name' => 'Welcome email',
                'subscription' => ['topicID' => 'topic_id'],
                'tags' => ['string'],
            ],
            providerKey: 'x',
            state: 'state',
            idempotencyKey: 'order-ORD-456-user-123',
            xIdempotencyExpiration: '604800',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieve(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->retrieve(
            'x',
            templateID: 'x'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->retrieve(
            'x',
            templateID: 'x',
            version: 'version'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateGetResponse::class, $result);
    }

    #[Test]
    public function testList(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->list('x');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateListResponse::class, $result);
    }

    #[Test]
    public function testArchive(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->archive('x', templateID: 'x');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testArchiveWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->archive('x', templateID: 'x');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testListVersions(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->listVersions(
            'x',
            templateID: 'x'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(
            NotificationTemplateVersionListResponse::class,
            $result
        );
    }

    #[Test]
    public function testListVersionsWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->listVersions(
            'x',
            templateID: 'x'
        );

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

        $result = $this->client->journeys->templates->publish('x', templateID: 'x');

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testPublishWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->publish(
            'x',
            templateID: 'x',
            version: 'v321669910225',
            idempotencyKey: 'order-ORD-456-user-123',
            xIdempotencyExpiration: '604800',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertNull($result);
    }

    #[Test]
    public function testPutContent(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->putContent(
            'x',
            templateID: 'x',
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

        $result = $this->client->journeys->templates->putContent(
            'x',
            templateID: 'x',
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
    public function testPutLocale(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->putLocale(
            'x',
            templateID: 'x',
            notificationID: 'x',
            elements: [['id' => 'elem_1'], ['id' => 'elem_2']],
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

        $result = $this->client->journeys->templates->putLocale(
            'x',
            templateID: 'x',
            notificationID: 'x',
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

        $result = $this->client->journeys->templates->replace(
            'x',
            templateID: 'x',
            notification: [
                'brand' => ['id' => 'id'],
                'content' => [
                    'elements' => [['type' => 'text']], 'version' => '2022-01-01',
                ],
                'name' => 'name',
                'subscription' => ['topicID' => 'topic_id'],
                'tags' => ['string'],
            ],
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateGetResponse::class, $result);
    }

    #[Test]
    public function testReplaceWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->replace(
            'x',
            templateID: 'x',
            notification: [
                'brand' => ['id' => 'id'],
                'content' => [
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
                            'content' => 'content',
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
                    'version' => '2022-01-01',
                ],
                'name' => 'name',
                'subscription' => ['topicID' => 'topic_id'],
                'tags' => ['string'],
            ],
            state: 'state',
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(JourneyTemplateGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveContent(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->retrieveContent(
            'x',
            templateID: 'x'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationContentGetResponse::class, $result);
    }

    #[Test]
    public function testRetrieveContentWithOptionalParams(): void
    {
        if (UnsupportedMockTests::$skip) {
            $this->markTestSkipped('Mock server tests are disabled');
        }

        $result = $this->client->journeys->templates->retrieveContent(
            'x',
            templateID: 'x',
            version: 'version'
        );

        // @phpstan-ignore-next-line method.alreadyNarrowedType
        $this->assertInstanceOf(NotificationContentGetResponse::class, $result);
    }
}
