<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProfileVisit extends Model
{
    public $timestamps = false;
    protected $fillable = ['visited_at'];
}
