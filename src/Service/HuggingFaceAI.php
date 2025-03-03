<?php
namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

class HuggingFaceAI
{
    private $client;
    private $apiKey;
    private $apiUrl = 'https://api-inference.huggingface.co/models/tiiuae/falcon-7b-instruct';
    public function __construct(HttpClientInterface $client, string $huggingFaceApiKey)
    {
        $this->client = $client;
        $this->apiKey = $huggingFaceApiKey;  // Utiliser la clé API injectée
    }

    public function generateFinalChapter(string $story): string
    {
        $response = $this->client->request('POST', $this->apiUrl, [
            'headers' => [
                'Authorization' => 'Bearer ' . $this->apiKey,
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
