<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class UpdateEnvToMySQL extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'env:update-mysql 
                            {--db= : MySQL database name}
                            {--host=127.0.0.1 : MySQL host}
                            {--port=3306 : MySQL port}
                            {--user=root : MySQL username}
                            {--pass= : MySQL password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Update .env file to use MySQL instead of SQLite';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $envPath = base_path('.env');
        
        if (!file_exists($envPath)) {
            $this->error('.env file not found!');
            return 1;
        }

        // Get MySQL configuration
        $db = $this->option('db') ?: $this->ask('MySQL Database Name', 'sphee');
        $host = $this->option('host');
        $port = $this->option('port');
        $user = $this->option('user');
        $pass = $this->option('pass');
        
        if (empty($pass)) {
            $pass = $this->secret('MySQL Password (press Enter if no password)', false);
        }

        $this->info('Updating .env file...');

        $env = file_get_contents($envPath);
        
        // Update or add database configuration
        $updates = [
            'DB_CONNECTION' => 'mysql',
            'DB_HOST' => $host,
            'DB_PORT' => $port,
            'DB_DATABASE' => $db,
            'DB_USERNAME' => $user,
            'DB_PASSWORD' => $pass ?: '',
        ];

        foreach ($updates as $key => $value) {
            // Escape special characters for regex
            $escapedKey = preg_quote($key, '/');
            
            if (preg_match("/^{$escapedKey}=.*/m", $env)) {
                // Update existing
                $env = preg_replace("/^{$escapedKey}=.*/m", "{$key}={$value}", $env);
                $this->line("  ✓ Updated {$key}");
            } else {
                // Add new
                $env .= "\n{$key}={$value}";
                $this->line("  ✓ Added {$key}");
            }
        }

        file_put_contents($envPath, $env);
        
        $this->info('✓ .env file updated successfully!');
        $this->newLine();
        $this->warn('Note: You may need to clear config cache:');
        $this->line('  php artisan config:clear');
        
        return 0;
    }
}

