<?php

namespace Bpnpdl\EasyMail\Console;

use Illuminate\Console\Command;
use Symfony\Component\Process\Process;

class MailServeCommand extends Command
{
    protected $signature = 'mail:serve';
    protected $description = 'Start MailHog and open dashboard';

    public function handle(): int
    {
        $exePath = base_path('packages/bpnpdl/easy-mail/MailHog_windows_386.exe');

        if (!file_exists($exePath)) {
            $this->error('MailHog executable not found: ' . $exePath);
            return self::FAILURE;
        }

        $this->info('Starting MailHog...');
        $cmd = 'cmd /c start "" "' . $exePath . '"';
        Process::fromShellCommandline($cmd, dirname($exePath))->run();

        $url = 'http://localhost:8025';
        $this->info('MailHog UI: ' . $url);

        Process::fromShellCommandline('cmd /c start "" ' . $url)->run();

        return self::SUCCESS;
    }
}
