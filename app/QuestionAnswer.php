<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class QuestionAnswer extends Model
{
    
    protected $table='question_answer_tbl';

    protected $fillable = [
        'answer_campaign_id',
        'answer_flow_id',
        'answer_surveyer_id',
        'answer_question_id',
        'answer_participate_mobile',
        'answer_participate_anonymous',
        'question_answer_type',
        'question_answer_title',
        'question_answer_option_1',
        'question_answer_option_2',
        'question_answer_option_3',
        'question_answer_option_4',
        'question_answer_option_5',
        'question_answer_option_6',
        'question_answer_option_7',
        'question_answer_option_8',
        'question_answer_option_9',
        'question_answer_option_10',
        'question_answer_option_11',
        'question_answer_text_value',
        'question_answer_audio_value',
        'question_answer_video_value',
        'question_answer_validate_type',
        'question_answer_validate',
        'question_answer_status',
        'question_answer_created_by',
        'question_answer_updated_by'
    ];


    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = QuestionAnswer::where('question_answer_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }
}
