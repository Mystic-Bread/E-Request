<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Exception;

class MigrateToMySQL extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'migrate:sqlite-to-mysql 
                            {--mysql-db= : MySQL database name}
                            {--mysql-host=127.0.0.1 : MySQL host}
                            {--mysql-port=3306 : MySQL port}
                            {--mysql-user=root : MySQL username}
                            {--mysql-pass= : MySQL password}
                            {--skip-migrations : Skip running migrations on MySQL}
                            {--force : Force migration even if MySQL database is not empty}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Migrate data from SQLite to MySQL database';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting SQLite to MySQL migration...');
        
        // Get MySQL connection details
        $mysqlDb = $this->option('mysql-db') ?: $this->ask('MySQL Database Name', 'sphee');
        $mysqlHost = $this->option('mysql-host');
        $mysqlPort = $this->option('mysql-port');
        $mysqlUser = $this->option('mysql-user');
        $mysqlPass = $this->option('mysql-pass') ?: $this->secret('MySQL Password (leave empty if no password)');

        // Test SQLite connection
        $this->info('Testing SQLite connection...');
        try {
            // Ensure SQLite connection uses the correct database path
            $sqlitePath = database_path('database.sqlite');
            if (!file_exists($sqlitePath)) {
                $this->error('✗ SQLite database file not found at: ' . $sqlitePath);
                $this->warn('Make sure your SQLite database file exists before migrating.');
                return 1;
            }
            
            // Temporarily configure SQLite connection
            config(['database.connections.sqlite.database' => $sqlitePath]);
            DB::purge('sqlite');
            
            DB::connection('sqlite')->getPdo();
            $this->info('✓ SQLite connection successful');
        } catch (Exception $e) {
            $this->error('✗ SQLite connection failed: ' . $e->getMessage());
            return 1;
        }

        // Test MySQL connection
        $this->info('Testing MySQL connection...');
        try {
            config(['database.connections.mysql.host' => $mysqlHost]);
            config(['database.connections.mysql.port' => $mysqlPort]);
            config(['database.connections.mysql.database' => $mysqlDb]);
            config(['database.connections.mysql.username' => $mysqlUser]);
            config(['database.connections.mysql.password' => $mysqlPass]);
            
            DB::purge('mysql');
            DB::connection('mysql')->getPdo();
            $this->info('✓ MySQL connection successful');
        } catch (Exception $e) {
            $this->error('✗ MySQL connection failed: ' . $e->getMessage());
            $this->warn('Make sure:');
            $this->warn('1. XAMPP MySQL is running');
            $this->warn('2. Database "' . $mysqlDb . '" exists (create it in phpMyAdmin if needed)');
            $this->warn('3. Credentials are correct');
            return 1;
        }

        // Check if MySQL database has data
        $tables = DB::connection('mysql')->select("SHOW TABLES");
        if (count($tables) > 0 && !$this->option('force')) {
            if (!$this->confirm('MySQL database already has tables. Continue anyway?', false)) {
                $this->info('Migration cancelled.');
                return 0;
            }
        }

        // Run migrations on MySQL if not skipped
        if (!$this->option('skip-migrations')) {
            $this->info('Running migrations on MySQL...');
            $this->call('migrate', [
                '--database' => 'mysql',
                '--force' => true,
            ]);
        }

        // Get all tables from SQLite
        $this->info('Fetching tables from SQLite...');
        $sqliteTables = $this->getSqliteTables();
        $this->info('Found ' . count($sqliteTables) . ' tables');

        // Define table order to handle foreign keys (tables with no dependencies first)
        $tableOrder = $this->getTableOrder($sqliteTables);

        // Migrate data table by table
        $this->info('Starting data migration...');
        $bar = $this->output->createProgressBar(count($tableOrder));
        $bar->start();

        foreach ($tableOrder as $table) {
            try {
                $this->migrateTable($table);
                $bar->advance();
            } catch (Exception $e) {
                $bar->finish();
                $this->newLine();
                $this->error("Failed to migrate table '{$table}': " . $e->getMessage());
                if (!$this->confirm('Continue with next table?', true)) {
                    return 1;
                }
                $bar->start();
            }
        }

        $bar->finish();
        $this->newLine();
        $this->info('✓ Data migration completed successfully!');
        
        // Update .env file
        if ($this->confirm('Update .env file to use MySQL?', true)) {
            $this->updateEnvFile($mysqlDb, $mysqlHost, $mysqlPort, $mysqlUser, $mysqlPass);
        }

        return 0;
    }

    /**
     * Get all tables from SQLite database
     */
    private function getSqliteTables()
    {
        $tables = DB::connection('sqlite')->select(
            "SELECT name FROM sqlite_master WHERE type='table' AND name NOT LIKE 'sqlite_%' ORDER BY name"
        );
        
        return array_map(function($table) {
            return $table->name;
        }, $tables);
    }

    /**
     * Get table order considering foreign key dependencies
     */
    private function getTableOrder($tables)
    {
        // Define known dependency order (tables with no foreign keys first)
        $knownOrder = [
            'migrations',
            'departments',
            'registrar_admins',
            'users',
            'department_accounts',
            'announcements',
            'transaction_days',
            'documents',
            'document_files',
            'clearance_files',
            'document_requests',
            'student_clearance_uploads',
            'notifications',
            'department_approvals',
            'cache',
            'cache_locks',
            'jobs',
            'job_batches',
            'failed_jobs',
            'password_reset_tokens',
        ];

        $ordered = [];
        $remaining = $tables;

        // Add known tables in order
        foreach ($knownOrder as $table) {
            if (in_array($table, $remaining)) {
                $ordered[] = $table;
                $remaining = array_diff($remaining, [$table]);
            }
        }

        // Add any remaining tables
        $ordered = array_merge($ordered, $remaining);

        return $ordered;
    }

    /**
     * Migrate a single table
     */
    private function migrateTable($tableName)
    {
        // Check if table exists in MySQL
        $exists = DB::connection('mysql')->select(
            "SHOW TABLES LIKE '{$tableName}'"
        );

        if (empty($exists)) {
            $this->warn("Table '{$tableName}' does not exist in MySQL. Skipping...");
            return;
        }

        // Get all data from SQLite
        $data = DB::connection('sqlite')->table($tableName)->get();

        if ($data->isEmpty()) {
            return; // No data to migrate
        }

        // Clear existing data in MySQL
        // Use DELETE instead of TRUNCATE to avoid foreign key constraint issues
        // Temporarily disable foreign key checks
        DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=0');
        try {
            DB::connection('mysql')->table($tableName)->delete();
        } catch (Exception $e) {
            // If delete fails, try truncate (for tables without data)
            try {
                DB::connection('mysql')->table($tableName)->truncate();
            } catch (Exception $e2) {
                // If both fail, just continue - table might be empty or have constraints
            }
        }
        DB::connection('mysql')->statement('SET FOREIGN_KEY_CHECKS=1');

        // Insert data in chunks
        $chunks = $data->chunk(100);
        
        foreach ($chunks as $chunk) {
            $values = [];
            foreach ($chunk as $row) {
                $rowArray = (array) $row;
                // Convert to proper format for MySQL
                $values[] = array_map(function($value) {
                    if ($value === null) {
                        return null;
                    }
                    // Handle binary data
                    if (is_resource($value)) {
                        return stream_get_contents($value);
                    }
                    return $value;
                }, $rowArray);
            }

            if (!empty($values)) {
                // Get column names from first row
                $columns = array_keys($values[0]);
                
                // Build insert query
                $placeholders = '(' . implode(',', array_fill(0, count($columns), '?')) . ')';
                $allPlaceholders = implode(',', array_fill(0, count($values), $placeholders));
                
                $sql = "INSERT INTO `{$tableName}` (`" . implode('`, `', $columns) . "`) VALUES {$allPlaceholders}";
                
                $bindings = [];
                foreach ($values as $valueArray) {
                    foreach ($valueArray as $value) {
                        $bindings[] = $value;
                    }
                }

                DB::connection('mysql')->statement($sql, $bindings);
            }
        }
    }

    /**
     * Update .env file with MySQL configuration
     */
    private function updateEnvFile($db, $host, $port, $user, $pass)
    {
        $envPath = base_path('.env');
        
        if (!file_exists($envPath)) {
            $this->warn('.env file not found. Please update it manually.');
            return;
        }

        $env = file_get_contents($envPath);
        
        // Update database configuration
        $env = preg_replace('/^DB_CONNECTION=.*/m', 'DB_CONNECTION=mysql', $env);
        $env = preg_replace('/^DB_HOST=.*/m', "DB_HOST={$host}", $env);
        $env = preg_replace('/^DB_PORT=.*/m', "DB_PORT={$port}", $env);
        $env = preg_replace('/^DB_DATABASE=.*/m', "DB_DATABASE={$db}", $env);
        $env = preg_replace('/^DB_USERNAME=.*/m', "DB_USERNAME={$user}", $env);
        $env = preg_replace('/^DB_PASSWORD=.*/m', "DB_PASSWORD={$pass}", $env);

        // Add if they don't exist
        if (!preg_match('/^DB_CONNECTION=/m', $env)) {
            $env .= "\nDB_CONNECTION=mysql\n";
        }
        if (!preg_match('/^DB_HOST=/m', $env)) {
            $env .= "\nDB_HOST={$host}\n";
        }
        if (!preg_match('/^DB_PORT=/m', $env)) {
            $env .= "\nDB_PORT={$port}\n";
        }
        if (!preg_match('/^DB_DATABASE=/m', $env)) {
            $env .= "\nDB_DATABASE={$db}\n";
        }
        if (!preg_match('/^DB_USERNAME=/m', $env)) {
            $env .= "\nDB_USERNAME={$user}\n";
        }
        if (!preg_match('/^DB_PASSWORD=/m', $env)) {
            $env .= "\nDB_PASSWORD={$pass}\n";
        }

        file_put_contents($envPath, $env);
        $this->info('✓ .env file updated');
    }
}

