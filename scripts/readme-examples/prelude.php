<?php

declare(strict_types=1);

/*
 * Loaded with `-d auto_prepend_file` before every README block that
 * scripts/readme-examples/check.php runs. It:
 *
 *   - loads the SDK through Composer's autoloader,
 *   - swaps the HTTP client the SDK discovers (php-http/discovery) for an
 *     in-process stub, so a block can never reach the network or the real
 *     Courier API, whatever base URL or key it uses,
 *   - turns PHP warnings and notices (e.g. an undefined variable) into
 *     failures, and
 *   - reports uncaught errors against the README line they came from.
 */

namespace ReadmeExamples;

use Http\Discovery\ClassDiscovery;
use Http\Discovery\Psr17FactoryDiscovery;
use Http\Discovery\Strategy\DiscoveryStrategy;
use Psr\Http\Client\ClientInterface;
use Psr\Http\Message\RequestInterface;
use Psr\Http\Message\ResponseInterface;

require dirname(__DIR__, 2).'/vendor/autoload.php';

/**
 * Answers every request with 200 and a small JSON body, and records what was
 * sent. Responses are deliberately minimal: add an entry to RESPONSES when a
 * README example reads a field from a response.
 */
final class StubTransport implements ClientInterface
{
    /** Response bodies by "METHOD /path". Anything else gets `{}`. */
    private const RESPONSES = [
        'POST /send' => ['requestId' => 'readme-check-request-id'],
    ];

    /** @var list<string> */
    public static array $requests = [];

    public function sendRequest(RequestInterface $request): ResponseInterface
    {
        $key = $request->getMethod().' '.$request->getUri()->getPath();
        self::$requests[] = $key;

        $body = json_encode(self::RESPONSES[$key] ?? new \stdClass, JSON_THROW_ON_ERROR);

        return Psr17FactoryDiscovery::findResponseFactory()
            ->createResponse(200)
            ->withHeader('Content-Type', 'application/json')
            ->withBody(Psr17FactoryDiscovery::findStreamFactory()->createStream($body))
        ;
    }
}

final class StubTransportStrategy implements DiscoveryStrategy
{
    public static function getCandidates($type)
    {
        if (ClientInterface::class === $type) {
            return [['class' => StubTransport::class, 'condition' => true]];
        }

        return [];
    }
}

ClassDiscovery::prependStrategy(StubTransportStrategy::class);

/** Maps a line in the generated block file back to the README. */
function sourceLine(int $line): string
{
    $doc = getenv('README_CHECK_DOC') ?: 'README';
    $offset = (int) (getenv('README_CHECK_LINE_OFFSET') ?: 0);

    return $doc.':'.($line + $offset);
}

set_error_handler(static function (int $severity, string $message, string $file, int $line): bool {
    if (0 === (error_reporting() & $severity) || in_array($severity, [E_DEPRECATED, E_USER_DEPRECATED], true)) {
        return false;
    }

    throw new \ErrorException($message, 0, $severity, $file, $line);
});

set_exception_handler(static function (\Throwable $e): void {
    $script = realpath((string) $_SERVER['SCRIPT_FILENAME']);
    $where = null;

    $frames = [['file' => $e->getFile(), 'line' => $e->getLine()], ...$e->getTrace()];
    foreach ($frames as $frame) {
        if (isset($frame['file'], $frame['line']) && realpath($frame['file']) === $script) {
            $where = sourceLine($frame['line']);

            break;
        }
    }

    fwrite(STDERR, sprintf("%s: %s\n  at %s\n", $e::class, $e->getMessage(), $where ?? $e->getFile().':'.$e->getLine()));

    exit(1);
});

register_shutdown_function(static function (): void {
    foreach (StubTransport::$requests as $request) {
        fwrite(STDERR, "[readme-check] request: {$request}\n");
    }
});
