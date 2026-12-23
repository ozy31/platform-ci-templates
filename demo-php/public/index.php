<?php

declare(strict_types=1);

require __DIR__ . '/../vendor/autoload.php';

$health = new Demo\Health(['config' => static fn (): bool => getenv('APP_ENV') !== false]);
$uri = $_SERVER['REQUEST_URI'] ?? '/';
$path = is_string($uri) ? parse_url($uri, PHP_URL_PATH) : '/';

[$code, $body] = match ($path) {
    '/livez' => [200, $health->live()],
    '/readyz' => (static function () use ($health): array {
        $r = $health->ready();
        return [$r['status'] === 'ok' ? 200 : 503, $r];
    })(),
    default => [404, ['status' => 'not found']],
};

http_response_code($code);
header('Content-Type: application/json');
echo json_encode($body, JSON_THROW_ON_ERROR);
