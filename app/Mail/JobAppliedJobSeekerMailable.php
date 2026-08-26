<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class JobAppliedJobSeekerMailable extends Mailable
{

    use SerializesModels;

    public $job;
    public $jobApply;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($job, $jobApply)
    {
        $this->job = $job;
        $this->jobApply = $jobApply;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $school = $this->job->getSchool();
        $user = $this->jobApply->getUser();

        return $this->from(config('mail.recieve_to.address'), config('mail.recieve_to.name'))
                        ->replyTo(config('mail.recieve_to.address'), config('mail.recieve_to.name'))
                        ->to($user->email, $user->name)
                        ->subject($user->name . '" you have applied for this job "' . $this->job->title)
                        ->view('emails.job_applied_job_seeker_message')
                        ->with(
                                [
                                    'job_title' => $this->job->title,
                                    'school_name' => $school->name,
                                    'user_name' => $user->name,
                                    'school_link' => route('school.detail', $school->slug),
                                    'job_link' => route('job.detail', [$this->job->slug])
                                ]
        );
    }

}
