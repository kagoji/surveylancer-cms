<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvRequest extends Model
{
    use SoftDeletes;

    protected $table = 'cpv_requests';
    protected $guraded = [];
}
