<?php
/**
 * Loader konfigurasi environment (.env dan config/*.local.php).
 */

function loadEnvFile(string $path): void
{
    if (!is_file($path) || !is_readable($path)) {
        return;
    }

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#')) {
            continue;
        }
        $pos = strpos($trimmed, '=');
        if ($pos === false) {
            continue;
        }
        $key = trim(substr($trimmed, 0, $pos));
        $val = trim(substr($trimmed, $pos + 1));
        $val = trim($val, "\"'");

        if ($key !== '' && getenv($key) === false) {
            putenv("$key=$val");
            $_ENV[$key] = $val;
        }
    }
}

loadEnvFile(__DIR__ . '/../.env');

function getAiConfig(): array
{
    $localFile = __DIR__ . '/ai.local.php';
    if (is_file($localFile)) {
        $local = require $localFile;
        if (is_array($local)) {
            return [
                'endpoint' => $local['endpoint'] ?? 'https://omni.ib-center.com/v1/chat/completions',
                'api_key'  => $local['api_key'] ?? '',
                'model'    => $local['model'] ?? '',
                'timeout'  => (int)($local['timeout'] ?? 15),
            ];
        }
    }

    return [
        'endpoint' => getenv('OMNIROUTE_ENDPOINT') ?: 'https://omni.ib-center.com/v1/chat/completions',
        'api_key'  => getenv('OMNIROUTE_API_KEY') ?: '',
        'model'    => getenv('OMNIROUTE_MODEL') ?: '',
        'timeout'  => (int)(getenv('OMNIROUTE_TIMEOUT') ?: 15),
    ];
}
