<?php

namespace App\Listeners;


use App\Events\UserCreated;
use App\Jobs\SendEmailJob;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Queue\InteractsWithQueue;

class SendEmailListener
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
    public function handle(UserCreated $event): void
    {
        
        $user = $event->user;
        
        logger('ANTES DO DISPATCH');

        SendEmailJob::dispatch($user);

        logger('DEPOIS DO DISPATCH');

    }
}
