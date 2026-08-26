<?php

namespace App;

use App;
use Illuminate\Database\Eloquent\Model;

class FavouriteSchool extends Model
{

    protected $table = 'favourites_school';
    public $timestamps = true;
    protected $guarded = ['id'];
    //protected $dateFormat = 'U';
    protected $dates = ['created_at', 'updated_at'];

}
