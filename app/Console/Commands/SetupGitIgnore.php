<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Str;

class SetupGitIgnore extends Command
{
    protected $signature = 'mixpost:setup-gitignore';

    protected $description = 'Stop ignoring the lock file, the published assets and the migrations of this install';

    public function handle(): int
    {
        $path = base_path('.gitignore');

        if (! file_exists($path)) {
            return self::SUCCESS;
        }

        // The skeleton repository ignores these, but an install should keep them under version control.
        $patterns = [
            '# Ignored in this repository only',
            '# from a new install',
            'composer.lock',
            'public/vendor/mixpost',
            'database/migrations/',
            '!database/migrations/',
        ];

        $content = collect(file($path))
            ->reject(fn (string $line) => Str::startsWith($line, $patterns))
            ->implode('');

        file_put_contents($path, rtrim($content).PHP_EOL);

        $this->components->info('.gitignore is ready for this install.');

        return self::SUCCESS;
    }
}
