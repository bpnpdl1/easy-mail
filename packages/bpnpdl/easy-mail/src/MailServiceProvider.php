<?php

namespace Bpnpdl\EasyMail;

use Illuminate\Support\ServiceProvider;

class MailServiceProvider extends ServiceProvider
{
    public function register(): void {}

    public function boot(): void
    {
        if ($this->app->runningInConsole()) {
            $this->commands([
                \Bpnpdl\EasyMail\Console\MailServeCommand::class,
            ]);
        }
    }
}
