<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvQuestion extends Model
{
    use SoftDeletes;
    protected $table = 'cpv_questions';
    protected $guarded = [];

    public function cpvBank()
    {
        return $this->belongsTo(CpvBank::class);
    }
}
