<?php

namespace App\Http\Livewire;

use Livewire\Component;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Http\Request;

class PromptManager extends Component
{
    public $promptText = '';

    protected $rules = [
        'promptText' => 'required|string|min:10|max:5000',
    ];

    public function submitPrompt(Request $request)
    {
        DB::table('ai_prompts')->insert([
            'prompt' => $request->promptText,
            'status' => 'pending',
            'created_at' => Carbon::now(),
        ]);

        return back()->with('success', '✅ Prompt submitted successfully!');
    }

    public function render()
    {
        $prompts = DB::table('ai_prompts')
            ->orderByDesc('created_at')
            ->limit(10)
            ->get();

        return view('livewire.prompt-manager', [
            'prompts' => $prompts,
        ]);
    }
}
