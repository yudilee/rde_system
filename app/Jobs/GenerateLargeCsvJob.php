<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\File;

class GenerateLargeCsvJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $filename;
    public $headers;
    public $data;
    public $userId;

    public function __construct(string $filename, array $headers, array $data, int $userId)
    {
        $this->filename = $filename;
        $this->headers = $headers;
        $this->data = $data;
        $this->userId = $userId;
    }

    public function handle(): void
    {
        $exportDir = storage_path('app/exports');
        if (!File::exists($exportDir)) {
            File::makeDirectory($exportDir, 0755, true);
        }

        $path = $exportDir . '/' . $this->filename;
        $file = fopen($path, 'w');

        // Add UTF-8 BOM for Excel compatibility
        fputs($file, "\xEF\xBB\xBF");

        fputcsv($file, $this->headers);

        foreach ($this->data as $row) {
            fputcsv($file, $row);
        }

        fclose($file);
    }
}
