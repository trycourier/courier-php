<?php

declare(strict_types=1);

/*
 * Checks the PHP code examples in README.md (and AGENTS.md, if present).
 * Run it with ./scripts/check-readme-examples after ./scripts/bootstrap.
 *
 * Every ```php block is checked as its own script, in three steps:
 *
 *   1. lint:  `php -l`.
 *   2. types: PHPStan against the SDK's types (phpstan.neon next to this
 *             file). This catches wrong method names, unknown named
 *             arguments, misspelled array keys and wrong response properties.
 *   3. run:   executed with a dummy API key. prelude.php replaces the HTTP
 *             client with an in-process stub, so nothing reaches the network.
 *
 * `<?php` is added when a block has none. A block that uses `$client` without
 * creating it gets `$client = new \Courier\Client();` after its `use` lines.
 * Both are added on existing lines, so reported line numbers match the file.
 *
 * To opt a block out, put one of these on the line right before its fence:
 *
 *   <!-- readme-check: skip -->    no checks at all (pseudo-code)
 *   <!-- readme-check: no-run -->  lint and analyse only (e.g. framework glue)
 */

const DOCS = ['README.md', 'AGENTS.md'];
const MARKERS = ['skip', 'no-run'];
const RUN_TIMEOUT_SECONDS = 60;

$root = dirname(__DIR__, 2);
chdir($root);

if (!is_file('vendor/autoload.php')) {
    fwrite(STDERR, "vendor/ is missing. Run ./scripts/bootstrap first.\n");

    exit(1);
}

$blocks = [];
$problems = [];

foreach (DOCS as $doc) {
    if (is_file($doc)) {
        array_push($blocks, ...extractBlocks($doc, $problems));
    }
}

$work = sys_get_temp_dir().'/courier-readme-examples-'.getmypid();
@mkdir($work, 0o777, true);

foreach ($blocks as $i => $block) {
    $blocks[$i]['file'] = sprintf('%s/%s-L%d.php', $work, str_replace('.', '-', $block['doc']), $block['line']);
    file_put_contents($blocks[$i]['file'], buildScript($block['code']));
}

$checked = array_filter($blocks, static fn (array $b) => 'skip' !== $b['mode']);

echo '==> Found '.count($blocks).' PHP block(s) in '.implode(', ', array_filter(DOCS, 'is_file'))."\n";
foreach ($blocks as $block) {
    if ('check' !== $block['mode']) {
        echo '    '.where($block)." marked readme-check: {$block['mode']}\n";
    }
}

// 1. Lint.
echo "==> Linting\n";
$parsed = [];
foreach ($checked as $i => $block) {
    [$code, $out] = run([PHP_BINARY, '-l', $block['file']]);
    if (0 === $code) {
        $parsed[$i] = $block;

        continue;
    }
    preg_match('/^(?:PHP )?(?:Parse|Fatal) error:\s*(.*?) in .+ on line (\d+)/m', $out, $m);
    $problems[] = $m
        ? where($block, (int) $m[2]).": {$m[1]}"
        : where($block).": php -l failed:\n".$out;
}

// 2. Static analysis.
echo "==> Running PHPStan\n";
if ($parsed) {
    $byFile = [];
    foreach ($parsed as $block) {
        $byFile[(string) realpath($block['file'])] = $block;
    }

    [, $out, $err] = run([
        PHP_BINARY, 'vendor/bin/phpstan', 'analyse',
        '--configuration=scripts/readme-examples/phpstan.neon',
        '--autoload-file=scripts/readme-examples/UnknownArrayKeyRule.php',
        '--error-format=json', '--no-progress', '--memory-limit=2G',
        ...array_keys($byFile),
    ], mergeStderr: false);

    $result = json_decode($out, true);
    if (!is_array($result)) {
        $problems[] = "PHPStan did not return a result:\n".$out.$err;
    } else {
        foreach ($result['errors'] ?? [] as $error) {
            $problems[] = 'PHPStan: '.$error;
        }
        foreach ($result['files'] ?? [] as $file => $info) {
            $block = $byFile[(string) realpath($file)] ?? null;
            foreach ($info['messages'] as $msg) {
                $id = isset($msg['identifier']) ? " [{$msg['identifier']}]" : '';
                $problems[] = ($block ? where($block, $msg['line'] ?? null) : $file).": {$msg['message']}{$id}";
            }
        }
    }
}

// 3. Run.
echo "==> Running blocks against a stub transport (no network)\n";
foreach ($parsed as $block) {
    if ('no-run' === $block['mode']) {
        continue;
    }

    [$code, $out] = run(
        [PHP_BINARY, '-d', 'auto_prepend_file='.__DIR__.'/prelude.php', '-d', 'display_errors=stderr', '-d', 'error_reporting=-1', $block['file']],
        env: [
            'COURIER_API_KEY' => 'readme-check-dummy-key',
            // Never resolves. The stub transport means it's never dialled anyway.
            'COURIER_BASE_URL' => 'http://readme-check.invalid',
            'README_CHECK_DOC' => $block['doc'],
            'README_CHECK_LINE_OFFSET' => (string) $block['line'],
        ],
        timeout: RUN_TIMEOUT_SECONDS,
    );

    $requests = [];
    $lines = [];
    foreach (explode("\n", rtrim($out)) as $line) {
        if (str_starts_with($line, '[readme-check] request: ')) {
            $requests[] = substr($line, strlen('[readme-check] request: '));
        } elseif ('' !== $line) {
            $lines[] = $line;
        }
    }

    if (0 === $code) {
        echo '    ok '.where($block).($requests ? ' ('.implode(', ', $requests).')' : '')."\n";
    } else {
        $problems[] = where($block)." failed when run:\n      ".implode("\n      ", $lines);
    }
}

array_map('unlink', glob($work.'/*.php') ?: []);
@rmdir($work);

if ($problems) {
    echo "\n".count($problems)." problem(s) in the README examples:\n\n";
    foreach ($problems as $problem) {
        echo "  - {$problem}\n";
    }
    echo "\nFix the example, or if a block can't be checked, put <!-- readme-check: skip --> (or no-run) on the line before its fence.\n";

    exit(1);
}

echo "\nAll ".count($checked)." checked README example(s) passed.\n";

/**
 * @param list<string> $problems
 *
 * @return list<array{doc: string, line: int, code: list<string>, mode: string}>
 */
function extractBlocks(string $doc, array &$problems): array
{
    $lines = file($doc, FILE_IGNORE_NEW_LINES) ?: [];
    $blocks = [];
    $marker = null;

    for ($i = 0, $n = count($lines); $i < $n; ++$i) {
        $line = $lines[$i];

        if (preg_match('/^\s*<!--\s*readme-check:\s*(\S+)\s*-->\s*$/', $line, $m)) {
            if (!in_array($m[1], MARKERS, true)) {
                $problems[] = "{$doc}:".($i + 1).": unknown marker 'readme-check: {$m[1]}' (use one of: ".implode(', ', MARKERS).')';
            }
            $marker = $m[1];

            continue;
        }

        if (!preg_match('/^( *)(`{3,}|~{3,})\s*([^\s`]*)/', $line, $m)) {
            if ('' !== trim($line)) {
                $marker = null;
            }

            continue;
        }

        [, $indent, $fence, $lang] = $m;
        $fenceLine = $i + 1;
        $closing = '/^ *'.preg_quote($fence[0], '/').'{'.strlen($fence).',}\s*$/';
        $code = [];

        for (++$i; $i < $n && !preg_match($closing, $lines[$i]); ++$i) {
            $code[] = str_starts_with($lines[$i], $indent) ? substr($lines[$i], strlen($indent)) : ltrim($lines[$i]);
        }

        if ($i >= $n) {
            $problems[] = "{$doc}:{$fenceLine}: code fence is never closed";
        }

        if ('php' === strtolower($lang)) {
            $blocks[] = ['doc' => $doc, 'line' => $fenceLine, 'code' => $code, 'mode' => $marker ?? 'check'];
        }

        $marker = null;
    }

    return $blocks;
}

/**
 * Turns a block into a standalone script without adding lines, so line N of
 * the script is line N after the fence in the doc.
 *
 * @param list<string> $code
 */
function buildScript(array $code): string
{
    if (!$code) {
        $code = [''];
    }
    $source = implode("\n", $code);

    if (preg_match('/\$client\b/', $source) && !preg_match('/\$client\s*=[^=>]/', $source)) {
        // The header is the leading run of blank, `<?php`, `declare` and `use` lines.
        $header = -1;
        foreach ($code as $i => $line) {
            if (!preg_match('/^\s*(<\?php\s*|(declare|use)\b[^;]*;\s*)?$/', $line)) {
                break;
            }
            $header = $i;
        }

        $define = '$client = new \Courier\Client();';
        if ($header >= 0) {
            $code[$header] = rtrim($code[$header]).' '.$define;
        } else {
            $code[0] = $define.' '.$code[0];
        }
    }

    if (!preg_match('/^\s*<\?php/', implode("\n", $code))) {
        $code[0] = '<?php '.$code[0];
    }

    return implode("\n", $code)."\n";
}

/** @param array{doc: string, line: int} $block */
function where(array $block, ?int $scriptLine = null): string
{
    return $block['doc'].':'.(null === $scriptLine ? $block['line'] : $block['line'] + $scriptLine);
}

/**
 * Runs a command and returns [exit code, output, stderr]. Stderr is part of
 * the output unless $mergeStderr is false.
 *
 * @param list<string> $cmd
 * @param array<string, string> $env
 *
 * @return array{int, string, string}
 */
function run(array $cmd, array $env = [], ?int $timeout = null, bool $mergeStderr = true): array
{
    $errFile = $mergeStderr ? null : (string) tempnam(sys_get_temp_dir(), 'readme-check-');
    $spec = [0 => ['file', '/dev/null', 'r'], 1 => ['pipe', 'w'], 2 => null === $errFile ? ['redirect', 1] : ['file', $errFile, 'w']];
    $proc = proc_open($cmd, $spec, $pipes, null, [...getenv(), ...$env]);
    if (!is_resource($proc)) {
        return [1, 'could not start: '.implode(' ', $cmd), ''];
    }

    stream_set_blocking($pipes[1], false);
    $out = '';
    $deadline = null === $timeout ? null : microtime(true) + $timeout;

    while (true) {
        $read = [$pipes[1]];
        $write = $except = null;
        if (false !== stream_select($read, $write, $except, 0, 200_000) && $read) {
            $out .= (string) fread($pipes[1], 65536);
        }

        $status = proc_get_status($proc);
        $timedOut = null !== $deadline && microtime(true) > $deadline;
        if (!$status['running'] || $timedOut) {
            if ($timedOut) {
                proc_terminate($proc, 9);
            }
            $out .= (string) stream_get_contents($pipes[1]);
            fclose($pipes[1]);
            proc_close($proc);
            $err = '';
            if (null !== $errFile) {
                $err = (string) file_get_contents($errFile);
                unlink($errFile);
            }

            return $timedOut
                ? [1, $out."\ntimed out after {$timeout}s", $err]
                : [$status['exitcode'], $out, $err];
        }
    }
}
