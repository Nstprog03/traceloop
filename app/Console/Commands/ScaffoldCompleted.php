<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Str;
use Carbon\Carbon;

class ScaffoldCompleted extends Command
{
    protected $signature = 'scaffold:completed';
    protected $description = 'Processes completed AI prompts and writes Laravel scaffolds';

    protected string $laravelRoot = 'current project path'; // same as in Python
    protected string $mainLaravelRoot = '/var/www/html';    // composer root

    public function handle()
    {
        $completed = $this->fetchCompletedPrompts();

        if ($completed->isEmpty()) {
            $this->warn('⚠️ No pending prompts found.');
            return Command::SUCCESS;
        }

        foreach ($completed as $prompt) {
            $this->saveService($prompt->id, $prompt->prompt, $prompt->result);
        }

        return Command::SUCCESS;
    }

    protected function fetchCompletedPrompts()
    {
        return DB::table('ai_prompts')
            ->where('status', 'done')
            ->orderByDesc('created_at')
            ->limit(5)
            ->get();
    }

    protected function saveService($promptId, $promptText, $result)
    {
        $slug = Str::slug(Str::limit($promptText, 48, ''));

        $files = $this->extractCodeBlocks($result);

        // Filter only laravel-ui files
        $laravelFiles = collect($files)->filter(function ($code, $path) {
            return Str::startsWith($path, 'laravel-ui/');
        })->mapWithKeys(function ($code, $path) {
            return [$this->stripLaravelUiPrefix($path) => $code];
        });

        if ($laravelFiles->isEmpty()) {
            $this->warn("❌ No Laravel files found for prompt {$promptId}");
            return;
        }

        // Ensure Laravel directory exists
        File::ensureDirectoryExists($this->laravelRoot);

        $this->info('📦 Writing Laravel project files (skipping existing ones)...');

        $cleaned = [];
        foreach ($laravelFiles as $path => $code) {
            // Remove "composer require" lines
            $filtered = collect(explode("\n", $code))
                ->reject(fn($line) => Str::startsWith(trim($line), 'composer require'))
                ->implode("\n");

            $cleaned[$path] = $filtered;
        }

        foreach ($cleaned as $relPath => $code) {
            $absPath = base_path($this->laravelRoot . '/' . $relPath);
            File::ensureDirectoryExists(dirname($absPath));

            // Check if file exists before writing
            if (File::exists($absPath)) {
                $this->warn("⚠️ Skipped (already exists): {$relPath}");
                continue;
            }

            // Ensure PHP tag for code files
            if (Str::endsWith($relPath, '.php') &&
                !Str::endsWith($relPath, '.blade.php') &&
                !Str::startsWith(trim($code), '<?php')) {
                $code = "<?php\n\n" . $code;
            }

            File::put($absPath, $code);
            $this->line("✅ Wrote Laravel file: {$relPath}");
        }

        // Run composer installs
        $composerCmds = $this->extractComposerRequires($laravelFiles->toArray());
        if (!empty($composerCmds)) {
            $this->info("📦 Installing composer dependencies in {$this->mainLaravelRoot} ...");
            foreach ($composerCmds as $cmd) {
                $this->runShell("cd {$this->mainLaravelRoot} && {$cmd}");
            }
        }

        // Run migrations
        $this->info('🧪 Running php artisan migrate...');
        $this->runShell("cd {$this->laravelRoot} && php artisan migrate");

        // Register service in DB
        $this->registerService($promptId, $slug, $promptText, $this->laravelRoot);
    }

    protected function stripLaravelUiPrefix($path)
    {
        return Str::startsWith($path, 'laravel-ui/')
            ? Str::after($path, 'laravel-ui/')
            : $path;
    }

    protected function extractCodeBlocks(string $text): array
    {
        $pattern = '/#\s*file:\s*(.+)/';
        $parts = preg_split($pattern, $text, -1, PREG_SPLIT_DELIM_CAPTURE);

        $files = [];
        for ($i = 1; $i < count($parts); $i += 2) {
            $path = trim($parts[$i]);
            $code = trim($parts[$i + 1] ?? '');
            $files[$path] = $code;
        }

        return $files;
    }

    protected function extractComposerRequires(array $files): array
    {
        $requires = [];
        foreach ($files as $code) {
            foreach (explode("\n", $code) as $line) {
                if (Str::startsWith(trim($line), 'composer require')) {
                    $requires[] = trim($line);
                }
            }
        }
        return $requires;
    }

    protected function registerService($promptId, $slug, $prompt, $path)
    {
        DB::table('ai_services')->insert([
            'slug' => $slug,
            'prompt' => $prompt,
            'framework' => 'laravel',
            'path' => $path,
        ]);

        DB::table('ai_prompts')
            ->where('id', $promptId)
            ->update([
                'status' => 'completed',
                'completed_at' => Carbon::now(),
            ]);

        $this->info("🧾 Registered service '{$slug}' in ai_services.");
    }

    protected function runShell(string $cmd)
    {
        $this->line("→ $cmd");
        exec($cmd, $output, $exitCode);
        if ($exitCode !== 0) {
            $this->error("⚠️ Command failed: {$cmd}");
        }
    }
}
