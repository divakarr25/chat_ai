<?php
namespace App\Libraries;
use GuzzleHttp\Client;

class OpenAiClient
{
    protected $client;
    protected $apiKey;

    public function __construct()
    {
        $this->apiKey = getenv('OPENAI_API_KEY');
        $this->client = new Client([
            'base_uri' => 'https://api.openai.com/v1/',
            'headers' => [
                'Authorization' => "Bearer {$this->apiKey}",
                'Content-Type' => 'application/json',
            ],
        ]);
    }

public function chatCompletion($messages)
{
    $payload = [
        'model' => 'gpt-3.5-turbo',
        'messages' => $messages,
    ];
    try {
        $response = $this->client->post('chat/completions', [
            'json' => $payload,
        ]);
        $data = json_decode($response->getBody(), true);
        return $data['choices'][0]['message']['content'] ?? 'Sorry, no response';
    } catch (\Exception $e) {
        return 'OpenAI error: ' . $e->getMessage();
    }
}

}
