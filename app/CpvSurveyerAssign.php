<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvSurveyerAssign extends Model
{
    use SoftDeletes;
    protected $table = 'cpv_surveyer_assigns';
    protected $guarded = [];
}
