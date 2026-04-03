<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;
use Maatwebsite\Excel\Facades\Excel; // For Excel export (discussed later)
use App\Exports\FunctionalityIndexExport; // Custom export class

class GenerateFunctionalityIndex extends Command
{
    protected $signature = 'generate:functionality-index';
    protected $description = 'Generate functionality index of the project';

    public function handle()
    {
        $modules = [];
        
        // Scan Controllers
        $controllerPath = app_path('Http/Controllers');
        $controllers = $this->scanDirectory($controllerPath);

        $modules['Controllers'] = $controllers;

        // Scan Models
        $modelPath = app_path('Models');
        $models = $this->scanDirectory($modelPath);

        $modules['Models'] = $models;

        // Add other relevant modules like Middleware, Services, etc.
        // ...

        // Export to Excel
        Excel::store(new FunctionalityIndexExport($modules), 'functionality_index.xlsx');
        $this->info('Functionality index generated and exported to Excel.');
    }

    private function scanDirectory($path)
    {
        $files = File::allFiles($path);
        $moduleFiles = [];

        foreach ($files as $file) {
            $moduleFiles[] = [
                'name' => $file->getFilename(),
                'path' => $file->getRelativePathname(),
                // Add more details as needed like class/method names, etc.
            ];
        }

        return $moduleFiles;
    }
}
