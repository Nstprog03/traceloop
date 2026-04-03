<?php

// app/Services/ChatGPTService.php
namespace App\Services;

use App\Models\DeviationSecond;
use OpenAI\Laravel\Facades\OpenAI;

class ChatGPTService
{
    public function askQuestion($question, $deviation_id, $secondtime = 'no') {
        try {
            // Send the question to the OpenAI API
            $response = OpenAI::chat()->create([
                "model" => "gpt-3.5-turbo", // Switch to gpt-3.5-turbo or gpt-4
                "messages" => [
                    [
                        "role" => "user",
                        "content" => $question,
                    ],
                ],
                "max_tokens" => 4096,
            ]);

            if($secondtime == 'yes'){
                DeviationSecond::where('id', $deviation_id)->update(['chatgpt_question' => $question, 'second_response' => $response['choices'][0]['message']['content']]);
            }
            else{
                DeviationSecond::where('id', $deviation_id)->update(['chatgpt_question' => $question, 'chatgpt_response' => $response['choices'][0]['message']['content']]);
            }

            //$chatgpt_response = $response['choices'][0]['message']['content'];

            // Return the answer
            $checkformExist = DeviationSecond::where('id', $deviation_id)->first();
            return view('deviation.chatgpt_response', compact('checkformExist'));
        } catch (\Exception $e) {
            // Handle errors
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }
}