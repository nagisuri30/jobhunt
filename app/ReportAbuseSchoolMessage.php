<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportAbuseSchoolMessage extends Model
{

    protected $table = 'report_abuse_school_messages';
    public $timestamps = true;
    protected $guarded = ['id'];
    //protected $dateFormat = 'U';
    protected $dates = ['created_at', 'updated_at'];

}
