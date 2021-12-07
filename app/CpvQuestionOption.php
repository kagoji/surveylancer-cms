<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvQuestionOption extends Model
{
    use SoftDeletes;
    protected $table = 'cpv_question_options';
    protected $guarded = [];
}
