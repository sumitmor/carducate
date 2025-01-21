<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ImportTablesData extends Command
{
    protected $signature = 'tables:import {files*}';
    protected $description = 'Import JSON data into multiple database tables';

    public function handle()
    {
        $files = $this->argument('files');

        foreach ($files as $file) {
            try {
                if (!Storage::disk('local')->exists($file)) {
                    $this->error("File {$file} does not exist.");
                    continue;
                }

                $data = json_decode(Storage::disk('local')->get($file), true);

                if (!is_array($data)) {
                    $this->error("Invalid JSON format in file {$file}");
                    continue;
                }

                $table = explode('_backup_', $file)[0]; // Extract table name from file
                DB::table($table)->insert($data);

                $this->info("Data imported into table {$table} successfully.");
            } catch (\Exception $e) {
                $this->error("Failed to import file {$file}: " . $e->getMessage());
            }
        }
    }
}
