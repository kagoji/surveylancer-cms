<?php

namespace App;

use Illuminate\Support\Facades\DB;
use Illuminate\Database\Eloquent\Model;

class Question extends Model
{
    
    protected $table='question_tbl';

    protected $fillable = [
        'question_campaign_name',
        'question_campaign_id',
        'question_type',
        'answer_type',
        'question_position',
        'question_title',
        'question_option_1',
        'question_option_1_image',
        'question_option_2',
        'question_option_2_image',
        'question_option_3',
        'question_option_3_image',
        'question_option_4',
        'question_option_4_image',
        'question_option_5',
        'question_option_5_image',
        'question_option_6',
        'question_option_6_image',
        'question_option_7',
        'question_option_7_image',
        'question_option_8',
        'question_option_8_image',
        'question_option_9',
        'question_option_9_image',
        'question_option_10',
        'question_option_10_image',
        'question_option_11',
        'question_option_11_image',
        'question_option_new',
        'matrix_question_set',
        'matrix_set_title',
        'is_matrix_title',
        'question_image',
        'question_video',
        'question_special',
        'question_points',
        'question_published_date',
        'question_published_status',
        'question_status',
        'question_answer_editable',
        'is_ces',
        'is_nps',
        'is_csat',
        'question_created_by',
        'question_updated_by'
    ];

    /**
     * get all content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getAllContent($count)
    {
        $data = Question::where('question_status',1)
            ->orderBy('id','desc')
            ->paginate($count);
        return $data;
    }


    /**
     * get single content.
     *
     * @param int $count
     * @return mixed
     */
    public static function getSingleQuestion($id)
    {

        $all_question_info = \DB::table('question_tbl')->where('id',$id)->where('question_status','1')->first();
        return $all_question_info;

    }
    
    /**
     * get App Servey Question Data By Mobile.
     *
     * @param campaign_id
     * @param mobile
     * @return question
     */
    public static function getAppServeyQuestionDataByMobile($campaign_id,$mobile){

        //$question = DB::select('select * from question_tbl where question_campaign_id=? AND answer_type NOT IN ("matrix","flash_image","audio") AND id NOT IN (select answer_question_id from question_answer_tbl where answer_participate_mobile=? AND answer_campaign_id=?)  ORDER BY question_tbl.id asc LIMIT ?', [$campaign_id,$mobile,$campaign_id,1]);
        
        #Audio Allow 19-05-2024
        $question = DB::select('select * from question_tbl where question_campaign_id=? AND answer_type NOT IN ("matrix","flash_image") AND id NOT IN (select answer_question_id from question_answer_tbl where answer_participate_mobile=? AND answer_campaign_id=?)  ORDER BY question_tbl.id asc LIMIT ?', [$campaign_id,$mobile,$campaign_id,1]);

        return $question;
    }

    /**
     * get App Servey Question Data By Device.
     *
     * @param campaign_id
     * @param mobile
     * @return device_id
     */
    public static function getAppServeyQuestionDataByDevice($campaign_id,$device_id){

        //$question = DB::select('select * from question_tbl where question_campaign_id=? AND answer_type NOT IN ("matrix","flash_image","audio")  AND id NOT IN (select answer_question_id from question_answer_tbl where answer_participate_anonymous=? AND answer_campaign_id=?)  ORDER BY question_tbl.id asc LIMIT ?', [$campaign_id,$device_id,$campaign_id,1]);
        
        #Audio Allow 19-05-2024
        $question = DB::select('select * from question_tbl where question_campaign_id=? AND answer_type NOT IN ("matrix","flash_image")  AND id NOT IN (select answer_question_id from question_answer_tbl where answer_participate_anonymous=? AND answer_campaign_id=?)  ORDER BY question_tbl.id asc LIMIT ?', [$campaign_id,$device_id,$campaign_id,1]);

        return $question;
    }


}
