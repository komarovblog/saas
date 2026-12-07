<?php

declare(strict_types=1);

use App\Kernel;
use Symfony\Component\HttpFoundation\Request;

$root = dirname(__DIR__, 2);
require $root.'/vendor/autoload.php';

$kernel = new Kernel('test', false);

try {
    $request = Request::create('/', 'GET');
    $response = $kernel->handle($request);
    $html = $response->getContent();

    if ($response->getStatusCode() !== 200 || !is_string($html)
        || !str_contains($html, 'data-testid="core-ready"')
        || !str_contains($html, '/assets/tabler/tabler.min.css')) {
        throw new RuntimeException('Unexpected home response: HTTP '.$response->getStatusCode());
    }

    $asset = $root.'/public/assets/tabler/tabler.min.css';
    $css = is_file($asset) ? file_get_contents($asset) : false;
    if (!is_string($css) || strlen($css) < 10000 || !str_contains($css, '.card')) {
        throw new RuntimeException('Tabler CSS missing or invalid.');
    }

    $kernel->terminate($request, $response);
    fwrite(STDOUT, "PASS: Symfony HTTP /, Twig and local Tabler CSS\n");
} catch (Throwable $e) {
    fwrite(STDERR, 'FAIL: '.$e->getMessage().PHP_EOL);
    exit(1);
} finally {
    $kernel->shutdown();
}
