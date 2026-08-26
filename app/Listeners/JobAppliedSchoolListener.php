<?php

namespace App\Listeners;

use Mail;
use App\Events\JobApplied;
use App\Mail\JobAppliedSchoolMailable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Contracts\Queue\ShouldQueue;

class JobAppliedSchoolListener implements ShouldQueue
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
    public function handle(JobApplied $event)
    {
        Mail::send(new JobAppliedSchoolMailable($event->job, $event->jobApply));
    }

}
