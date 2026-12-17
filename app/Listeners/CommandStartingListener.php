<?php

namespace App\Listeners;

use Illuminate\Console\Events\CommandStarting;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class CommandStartingListener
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
    public function handle(CommandStarting $event): void
    {
        if ($event->command === 'dusk') {
            print 'Running "npm run build" with .env.dusk.local values.' . PHP_EOL;
            exec('env -u REVERB_HOST -u VITE_REVERB_HOST npm run build -- --mode dusk.local --logLevel silent > /dev/null');
            print '"npm run build" run.' . PHP_EOL;
        }
    }
}
