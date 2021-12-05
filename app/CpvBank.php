<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvBank extends Model
{
    use SoftDeletes;
    protected $table = 'cpv_banks';
    protected $guarded = [];
}
