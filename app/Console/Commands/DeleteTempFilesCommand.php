<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class DeleteTempFilesCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:delete-temp-files-command';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Command description';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $pdfFiles = Storage::files('temp/pdf');

        $this->info('Starting delete temp files...');
        $deleted = 0;

        usort($pdfFiles, function($a, $b) {
            $pathA = Storage::path($a);
            $pathB = Storage::path($b);

            $timeA = filemtime($pathA);
            $timeB = filemtime($pathB);

            return $timeA <=> $timeB;
        });

        $filesToKeep = array_slice($pdfFiles, -5);

        foreach ($pdfFiles as $file) {
            if (!in_array($file, $filesToKeep)) {
                Storage::delete($file);
                $deleted++;
            }
        }

        $this->info('Deleted temp files: ' . $deleted);
    }
}
