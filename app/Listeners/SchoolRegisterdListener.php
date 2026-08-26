<?php

namespace App\Listeners;

use Mail;
use App\Events\SchoolRegistered;
use App\Mail\SchoolRegisteredMailable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class SchoolRegisterdListener implements ShouldQueue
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
     * @param  SchoolRegistered  $event
     * @return void
     */
    public function handle(SchoolRegistered $event)
    {
        Mail::send(new SchoolRegisteredMailable($event->school));
    }

}
