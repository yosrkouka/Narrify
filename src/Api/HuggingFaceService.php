<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class HuggingFaceService
{
    private $httpClient;
    private $apiToken;

    public function __construct(HttpClientInterface $httpClient, string $apiToken)
    {
        $this->httpClient = $httpClient;
        $this->apiToken = $apiToken;
    }

    public function isToxic(string $text): bool
    {
        $response = $this->httpClient->request('POST', 'https://api-inference.huggingface.co/models/facebook/roberta-hate-speech-dynabench-r4-target', [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'inputs' => $text,
            ],
        ]);

        $data = $response->toArray();

        // Check if the content is toxic
        if (isset($data[0]['label']) && $data[0]['label'] === 'hate' && $data[0]['score'] > 0.7) {
            return true; // Content is toxic
        }

        return false; // Content is safe
    }
}