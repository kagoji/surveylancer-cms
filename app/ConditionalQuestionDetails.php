<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ConditionalQuestionDetails extends Model
{
    
    protected $table='conditional_question_details_tbl';

    protected $fillable = [
        'conditional_question_id',
        'conditional_question_campaign_id',
        'question_for_option_1',
        'name_of_option_1',
        'question_for_option_2',
        'name_of_option_2',
        'question_for_option_3',
        'name_of_option_3',
        'question_for_option_4',
        'name_of_option_4',
        'question_for_option_5',
        'name_of_option_5',
        'question_for_option_6',
        'name_of_option_6',
        'question_for_option_7',
        'name_of_option_7',
        'question_for_option_8',
        'name_of_option_8',
        'question_for_option_9',
        'name_of_option_9',
        'question_for_option_10',
        'name_of_option_10',
        'question_for_option_11',
        'name_of_option_11',
        'conditional_question_status',
        'conditional_question_created_by',
        'conditional_question_updated_by',
    ];
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = ConditionalQuestionDetails::where('conditional_question_status',1)
            ->orderBy('id','desc')
            ->get();
        return $data;
    }

}
