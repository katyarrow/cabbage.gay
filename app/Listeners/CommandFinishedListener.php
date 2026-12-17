<?php

namespace App\Listeners;

use Illuminate\Console\Events\CommandFinished;
use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CommandFinishedListener
{
    /**
     * Create the event listener.
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     */
    public function handle(CommandFinished $event): void
    {
        if ($event->command === 'dusk') {
            print 'Running "npm run build" with default .env values to reset after tests.' . PHP_EOL;
            exec('npm run build -- --logLevel silent > /dev/null');
        }
    }
}
