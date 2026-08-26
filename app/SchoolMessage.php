<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class SchoolMessage extends Model
{

    protected $table = 'school_messages';
    public $timestamps = true;
    protected $guarded = ['id'];
    //protected $dateFormat = 'U';
    protected $dates = ['created_at', 'updated_at'];
}
