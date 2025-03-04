<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class HuggingFaceAI
{
    private $client;
    private $apiToken;
    private $toxicModelUrl = 'https://api-inference.huggingface.co/models/facebook/roberta-hate-speech-dynabench-r4-target';
    private $aiModelUrl = 'https://api-inference.huggingface.co/models/tiiuae/falcon-7b-instruct';
    
    public function __construct(HttpClientInterface $client, string $apiToken)
    {
        $this->client = $client;
        $this->apiToken = $apiToken;  // API key injected
    }

    // Check if content is toxic using the HuggingFace API
    public function isToxic(string $text): bool
    {
        $response = $this->client->request('POST', $this->toxicModelUrl, [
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

    // Generate a final chapter based on the given story
    public function generateFinalChapter(string $story): string
    {
        $response = $this->client->request('POST', $this->aiModelUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiToken,
                'Content-Type' => 'application/json',
            ],
            'json' => [
                'inputs' => "Voici l'histoire jusqu'à présent :\n\n$story\n\nÉcris un chapitre final captivant en français.",
                'parameters' => [
                    'max_new_tokens' => 300,
                    'temperature' => 0.7,
                ],
            ],
        ]);

        $content = $response->toArray();
        $generatedText = $content[0]['generated_text'] ?? 'Erreur lors de la génération.';

        // Strip out the introductory part that you added for context (if it exists)
        $generatedText = preg_replace('/^.*?Écris un chapitre final captivant en français\./s', '', $generatedText);
        $generatedText = strip_tags($generatedText);
        $generatedText = html_entity_decode($generatedText);

        // Return the cleaned result (only the generated final chapter text)
        return trim($generatedText);
    }
}
