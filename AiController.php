<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use OpenAI;

class AiController extends Controller
{
    public function generate(Request $request)
    {
        $client = OpenAI::client(env('OPENAI_API_KEY'));

        $result = $client->chat()->create([
            'model' => 'gpt-4',
            'messages' => [
                ['role' => 'system', 'content' => 'You are a helpful Laravel assistant.'],
                ['role' => 'user', 'content' => $request->input('prompt')],
            ],
        ]);

        $response = $result['choices'][0]['message']['content'] ?? 'No response generated.';

        return view('dashboard', compact('response'));
    }
}
