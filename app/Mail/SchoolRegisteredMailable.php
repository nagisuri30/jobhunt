<?php

namespace App\Mail;

use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class SchoolRegisteredMailable extends Mailable
{

    use SerializesModels;

    public $school;

    /**
     * Create a new message instance.
     *
     * @return void
     */
    public function __construct($school)
    {
        $this->school = $school;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->to(config('mail.recieve_to.address'), config('mail.recieve_to.name'))
                        ->subject('Employer/School "' . $this->school->name . '" has been registered on "' . config('app.name'))
                        ->view('emails.school_registered_message')
                        ->with(
                                [
                                    'name' => $this->school->name,
                                    'email' => $this->school->email,
                                    'link' => route('school.detail', $this->school->slug),
                                    'link_admin' => route('edit.school', ['id' => $this->school->id])
                                ]
        );
    }

}
