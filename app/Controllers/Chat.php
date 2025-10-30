<?php
namespace App\Controllers;
use App\Libraries\OpenAiClient;

class Chat extends \CodeIgniter\Controller
{
    protected $openAi;

    public function __construct()
    {
        $this->openAi = new OpenAiClient();
    }

    public function index()
    {
        return view('chat_view');
    }

    public function handleMessage()
    {
        $input = $this->request->getJSON();
        $userMessage = $input->message ?? '';
        $language = $input->language ?? 'en';

        // Advanced prompt engineering
        $messages = [
            ['role' => 'system', 'content' => 'You are a helpful, expert tutor of the Indian Constitution. Give accurate, clear, easy answers.'],
            ['role' => 'user', 'content' => $userMessage],
        ];

        // Add language hint
        if ($language === 'ta') {
            $messages[0]['content'] .= ' Reply in Tamil.';
        }

        // Call OpenAI
        $aiResponse = $this->openAi->chatCompletion($messages);

        // Debugging line - remove for production!
        file_put_contents('response_debug.txt', print_r($aiResponse, true));

        if (!$aiResponse || $aiResponse === '') {
            $aiResponse = "No valid response from AI.";
        }

        return $this->response->setJSON(['response' => $aiResponse]);
    }
}
