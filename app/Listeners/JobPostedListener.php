<?php

namespace App\Listeners;

use Mail;
use App\Events\JobPosted;
use App\Mail\JobPostedMailable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Support\Facades\Log;

class JobPostedListener implements ShouldQueue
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
    public function handle(JobPosted $event)
    {
        // Mail::send(new JobPostedMailable($event->job));
        Log::info('DID NOT SEND EVENT', ['event' => $event->job]);
    }

}
