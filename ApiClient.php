<?php

use GuzzleHttp\Client;
use GuzzleHttp\Exception\RequestException;

class ApiClient
{
    private Client $http;
    private string $apiKey;

    public function __construct(Client $http, string $apiKey)
    {
        $this->http   = $http;
        $this->apiKey = $apiKey;
    }

    public function getRandomCats(int $limit = 1): array
    {
        try {
            $response = $this->http->get('images/search', [
                'headers' => [
                    'x-api-key' => $this->apiKey,
                    'Accept'    => 'application/json',
                ],
                'query' => [
                    'limit' => $limit,
                ],
            ]);

            if ($response->getStatusCode() !== 200) {
                throw new \RuntimeException(
                    'Cat API returned HTTP ' . $response->getStatusCode()
                );
            }

            $body = (string) $response->getBody();
            $data = json_decode($body, true, 512, JSON_THROW_ON_ERROR);

            if (!is_array($data)) {
                throw new \RuntimeException('Unexpected Cat API response format');
            }

            return $data;

        } catch (RequestException $e) {
            throw new \RuntimeException('Error calling Cat API: ' . $e->getMessage(), 0, $e);
        } catch (\JsonException $e) {
            throw new \RuntimeException('Invalid JSON from Cat API: ' . $e->getMessage(), 0, $e);
        }
    }

    function mapCat(array $cat): array
    {
        if (!isset($cat['id'], $cat['url'])) {
            throw new RuntimeException('Missing required fields from Cat API');
        }

        $externalId = trim($cat['id']);
        $imageUrl   = filter_var($cat['url'], FILTER_VALIDATE_URL);

        if ($imageUrl === false) {
            throw new RuntimeException('Invalid image URL from Cat API');
        }

        return [
            'external_id' => $externalId,
            'image_url'   => $imageUrl
        ];
    }

}
