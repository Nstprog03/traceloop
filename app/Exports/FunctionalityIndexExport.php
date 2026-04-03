<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromArray;
use Maatwebsite\Excel\Concerns\WithHeadings;

class FunctionalityIndexExport implements FromArray, WithHeadings
{
    protected $data;

    public function __construct(array $data)
    {
        $this->data = $data;
    }

    public function array(): array
    {
        $exportData = [];
        $replaceWords = ['Controllers', 'Controller', 'Models', 'Model'];
        foreach ($this->data as $module => $files) {
            foreach ($files as $file) {
                $exportData[] = [
                    'Module' => $module,
                    'File Name' => str_replace($replaceWords, '', $file['name']),
                    'File Path' => str_replace($replaceWords, '', $file['path'])
                ];
            }
        }
        return $exportData;
    }

    public function headings(): array
    {
        return ['Module', 'File Name', 'File Path'];
    }
}
