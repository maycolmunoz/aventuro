<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;

class LaunchInstall extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'launch:install';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Install and fully prepare the backend: app key, JWT secret, storage link, migrations, permissions, and super admin user';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('🔧 Generating application key...');
        $this->call('key:generate');

        $this->info('🔑 Generating JWT secret...');
        $this->call('jwt:secret', [
            '--always-no' => true,
        ]);

        $this->info('📦 Running migrations...');
        $this->call('migrate', [
            '--seed' => true,
        ]);

        $this->info('🔗 Linking storage...');
        $this->call('storage:link', [
            '--force' => true,
        ]);

        $this->info('🔐 Generating permissions...');
        $this->call('launch:permissions');

        $this->info('👤 Creating Super Admin user...');
        $this->call('moonshine-rbac:user');

        $this->info('✅ Backend installed and ready.');
    }
}
