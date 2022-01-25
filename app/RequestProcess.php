<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RequestProcess extends Model
{
    use SoftDeletes;
    protected $table='request_processes';
    protected $guarded = [];
}
