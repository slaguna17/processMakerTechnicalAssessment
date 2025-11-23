<?php

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/ApiClient.php';

use Dotenv\Dotenv;
use GuzzleHttp\Client;

$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

$apiKey = $_ENV['API_KEY'] ?? null;

if (!$apiKey) {
    throw new RuntimeException('Missing API_KEY environment variable');
}

$httpClient = new Client([
    'base_uri' => 'https://api.thecatapi.com/v1/',
    'timeout'  => 10,
    'verify'   => false,
]);

$apiClient = new ApiClient($httpClient, $apiKey);

try {
    $cats = $apiClient->getRandomCats(1);

    foreach ($cats as $cat) {
        echo 'ID: ' . htmlspecialchars($cat['id']) . "<br>";
        echo 'URL: ' . htmlspecialchars($cat['url']) . "<br>";
    }

} catch (\Throwable $e) {
    echo 'Unexpected error: ' . $e->getMessage();
}
