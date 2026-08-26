<?php

namespace App\Events;

use App\School;
use Illuminate\Queue\SerializesModels;

class SchoolRegistered
{

    use SerializesModels;

    public $school;

    /**
     * Create a new event instance.
     *
     * @return void
     */
    public function __construct(School $school)
    {
        $this->school = $school;
    }

}
