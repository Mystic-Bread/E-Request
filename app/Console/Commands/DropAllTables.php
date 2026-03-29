<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class DropAllTables extends Command
{
    protected $signature = 'db:drop-all {--force : Force drop without confirmation}';
    protected $description = 'Drop all tables from the database';

    public function handle()
    {
        if (!$this->option('force')) {
            if (!$this->confirm('This will delete ALL tables and data. Are you sure?', false)) {
                $this->info('Operation cancelled.');
                return 0;
            }
        }

        $this->info('Dropping all tables...');

        try {
            // Disable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=0');

            // Get all tables
            $tables = DB::select('SHOW TABLES');
            $databaseName = DB::getDatabaseName();
            $tableKey = 'Tables_in_' . $databaseName;

            $dropped = 0;
            foreach ($tables as $table) {
                $tableName = $table->$tableKey;
                DB::statement("DROP TABLE IF EXISTS `{$tableName}`");
                $this->line("  Dropped: {$tableName}");
                $dropped++;
            }

            // Re-enable foreign key checks
            DB::statement('SET FOREIGN_KEY_CHECKS=1');

            $this->info("✓ Successfully dropped {$dropped} tables.");
            return 0;
        } catch (\Exception $e) {
            DB::statement('SET FOREIGN_KEY_CHECKS=1');
            $this->error('Error: ' . $e->getMessage());
            return 1;
        }
    }
}

