<?php

namespace App\Model;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Postcode extends Model
{
    use SoftDeletes;
    protected $table = 'postcodes';
    protected $guarded = [];
}
