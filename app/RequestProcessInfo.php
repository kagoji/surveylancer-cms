<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequestProcessInfo extends Model
{
    use SoftDeletes;
    protected $table='request_process_infos';
    protected $guarded = [];
}
