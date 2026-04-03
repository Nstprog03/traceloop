<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Carbon\Carbon;

class ProcessPrompts extends Command
{
    protected $signature = 'prompts:process';
    protected $description = 'Process pending AI prompts and save generated Laravel scaffolds';

    protected string $openaiKey;
    protected string $openaiEndpoint = 'https://api.openai.com/v1/chat/completions';

    public function __construct()
    {
        parent::__construct();
        $this->openaiKey = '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';
    }

    public function handle()
    {
        $prompts = $this->fetchPendingPrompts();

        if ($prompts->isEmpty()) {
            $this->info('✅ No pending prompts.');
            return Command::SUCCESS;
        }

        foreach ($prompts as $prompt) {
            $this->line("\n--- Processing prompt #{$prompt->id} ---");
            $this->line($prompt->prompt);

            $this->markProcessing($prompt->id);

            // Send the raw prompt text from DB directly
            $result = $this->runOpenAI($prompt->prompt);

            if (str_starts_with($result, 'OpenAI Error:')) {
                $this->saveResult($prompt->id, $result, false);
                $this->error("❌ Failed: {$result}");
            } else {
                $this->saveResult($prompt->id, $result, true);
                $this->info("✅ Result saved for prompt #{$prompt->id}");
            }
        }

        return Command::SUCCESS;
    }

    protected function fetchPendingPrompts()
    {
        return DB::table('ai_prompts')
            ->where('status', 'pending')
            ->orderBy('created_at', 'asc')
            ->limit(5)
            ->get();
    }

    protected function markProcessing($id)
    {
        DB::table('ai_prompts')
            ->where('id', $id)
            ->update(['status' => 'processing']);
    }

    protected function saveResult($id, $result, $success = true)
    {
        DB::table('ai_prompts')->where('id', $id)->update([
            'result' => $result,
            'status' => $success ? 'done' : 'error',
            'completed_at' => Carbon::now(),
        ]);
    }

    protected function runOpenAI($prompt)
    {
        try {
			$response = Http::withToken($this->openaiKey)
				->timeout(120) // allow slower generations
				->retry(2, 5000) // retry twice with delay
				->post($this->openaiEndpoint, [
					'model' => 'gpt-3o-mini',
					'messages' => [
						['role' => 'user', 'content' => $prompt]
					],
					'max_completion_tokens' => 8000
				]);

			if ($response->failed()) {
				return "OpenAI Error: " . $response->body();
			}

			return data_get($response->json(), 'choices.0.message.content', '');
		} catch (\Throwable $e) {
			return "OpenAI Error: " . $e->getMessage();
		}
    }
}
