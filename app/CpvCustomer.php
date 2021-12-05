<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvCustomer extends Model
{
    use SoftDeletes;
    protected $table = 'cpv_customers';
    protected $guarded = [];
}
