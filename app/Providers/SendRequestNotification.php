<?php

namespace App\Providers;

use App\Providers\RequestNotification;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SendRequestNotification
{
    /**
     * Create the event listener.
     *
     * @return void
     */
    public function __construct()
    {
        //
    }

    /**
     * Handle the event.
     *
     * @param  RequestNotification  $event
     * @return void
     */
    public function handle(RequestNotification $event)
    {
        //
    }
}
