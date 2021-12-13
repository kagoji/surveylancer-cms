<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class CpvQuestionAnswerProvider extends Model
{
    use SoftDeletes;

    protected $table = 'cpv_question_answers_provider';
    protected $guarded = [];
}
