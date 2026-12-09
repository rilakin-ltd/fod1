<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class DeployReadinessCommand extends Command
{
    protected $signature = 'deploy:readiness {--fail : Exit with code 1 when checks fail}';

    protected $description = 'Verify the app is ready for HostPinacle/cPanel deploy (run locally before push)';

    public function handle(): int
    {
        $failures = [];

        $this->line('Deploy readiness checks');
        $this->newLine();

        $repoRoot = dirname(base_path());
        $cpanelRoot = $repoRoot.DIRECTORY_SEPARATOR.'.cpanel.yml';
        $cpanelNested = base_path('.cpanel.yml');

        if (File::isFile($cpanelRoot)) {
            $this->components->info('fod1/.cpanel.yml exists at repo root');
        } else {
            $failures[] = 'Missing fod1/.cpanel.yml at Git repository root (required for Deploy HEAD commit)';
        }

        if (! File::isFile(base_path('deploy/hostpinacle/public_html-index.php'))) {
            $failures[] = 'Missing deploy/hostpinacle/public_html-index.php (required when docroot is public_html)';
        } else {
            $this->components->info('public_html index template present');
        }

        $htaccess = public_path('.htaccess');
        $htaccessBody = File::isReadable($htaccess) ? File::get($htaccess) : '';
        if (preg_match('/^\s*RewriteBase\s+\/fod1\/onagidev\/public\/?/m', $htaccessBody)) {
            $failures[] = 'public/.htaccess has XAMPP RewriteBase — remove before production (see .env.local.example)';
        } else {
            $this->components->info('public/.htaccess is production-safe (no XAMPP RewriteBase)');
        }

        if (File::isDirectory(public_path('marketplace'))) {
            $failures[] = 'Remove public/marketplace/ folder — it blocks Laravel /marketplace routes on Apache';
        } else {
            $this->components->info('No public/marketplace/ directory');
        }

        if (! File::isFile(base_path('.env.example'))) {
            $failures[] = 'Missing .env.example';
        } else {
            $this->components->info('.env.example present');
        }

        if (! File::isFile(base_path('resources/data/fodm-marketplace-categories.json'))) {
            $failures[] = 'Missing category catalogue JSON';
        } else {
            $this->components->info('Category catalogue JSON present');
        }

        try {
            $this->callSilently('marketplace:validate-category-catalogue');
            $this->components->info('Category catalogue validates');
        } catch (\Throwable $e) {
            $failures[] = 'Category catalogue validation failed: '.$e->getMessage();
        }

        if (! extension_loaded('pdo_mysql') && config('database.default') === 'mysql') {
            $this->components->warn('pdo_mysql not loaded (OK on local sqlite; required on HostPinacle for MySQL)');
        }

        $this->newLine();

        if ($failures === []) {
            $this->components->info('All deploy readiness checks passed.');

            return self::SUCCESS;
        }

        foreach ($failures as $message) {
            $this->components->error($message);
        }

        $this->newLine();
        $this->line('Server: onagidev/.env + document root → …/onagidev/public (see docs/CPANEL-GIT-DEPLOY.md)');

        if ($failures === []) {
            $this->line('Production URLs when DOMAIN_ROUTING=true: marketplace https://onagidev.net/ (not /marketplace); landing https://www.onagidev.net/');
        }

        return $this->option('fail') ? self::FAILURE : self::SUCCESS;
    }
}