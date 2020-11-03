<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class DemoQuestion extends Model
{
    
    protected $table='demo_question_tbl';

    protected $fillable = [
        'question_category',
        'question_category_name',
        'question_title',
        'question_type',
        'question_option_1',
        'question_option_2',
        'question_option_3',
        'question_option_4',
        'question_image',
        'question_description',
        'question_status',
        'created_by',
        'updated_by'
    ];

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = DemoQuestion::where('question_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }
}
