<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ExportTablesData extends Command
{
    protected $signature = 'tables:export {tables*}';
    protected $description = 'Export the content of multiple database tables to JSON files';

    public function handle()
    {
        $tables = $this->argument('tables');

        foreach ($tables as $table) {
            try {
                $data = DB::table($table)->get();

                $fileName = "{$table}_backup_" . date('Y_m_d_His') . ".json";
                Storage::disk('local')->put($fileName, $data->toJson());

                $this->info("Table {$table} exported to storage/app/{$fileName}");
            } catch (\Exception $e) {
                $this->error("Failed to export table {$table}: " . $e->getMessage());
            }
        }
    }
}
