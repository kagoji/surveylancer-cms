<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficeRequestProcess extends Model
{
    use SoftDeletes;
    protected $table = 'office_request_processes';
    protected $guarded = [];
}
