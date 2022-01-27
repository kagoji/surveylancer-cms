<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OfficeRequestProcessInfo extends Model
{
    use SoftDeletes;
    protected $table = 'office_request_process_infos';
    protected $guarded = [];
}
