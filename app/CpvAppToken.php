<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvAppToken extends Model
{
    use SoftDeletes;
    protected $table = 'cpv_app_tokens';
    protected $guarded = [];
}
