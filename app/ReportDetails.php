<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class ReportDetails extends Model
{

    protected $table='report_details_tbl';

    protected $fillable = [
        'report_details_campaign_id',
        'report_details_campaign_title',
        'report_details_question_id',
        'report_details_question_title',
        'report_question_option_1',
        'report_question_option_2',
        'report_question_option_3',
        'report_question_option_4',
        'report_question_option_5',
        'report_question_option_6',
        'report_question_option_7',
        'report_question_option_8',
        'report_question_option_9',
        'report_question_option_10',
        'report_question_option_11',
        'report_answer_option_1_count',
        'report_answer_option_2_count',
        'report_answer_option_3_count',
        'report_answer_option_4_count',
        'report_answer_option_5_count',
        'report_answer_option_6_count',
        'report_answer_option_7_count',
        'report_answer_option_8_count',
        'report_answer_option_9_count',
        'report_answer_option_10_count',
        'report_answer_option_11_count',
        'report_answer_1_percentage',
        'report_answer_2_percentage',
        'report_answer_3_percentage',
        'report_answer_4_percentage',
        'report_answer_5_percentage',
        'report_answer_6_percentage',
        'report_answer_7_percentage',
        'report_answer_8_percentage',
        'report_answer_9_percentage',
        'report_answer_10_percentage',
        'report_answer_11_percentage',
        'report_details_status',
        'report_details_created_by',
        'report_details_updated_by',
    ];
    
    
    /**
     * get all content.
     *
     * @return mixed
     */
    public static function getAllContent()
    {
        $data = ReportDetails::orderBy('id','desc')->get();
        return $data;
    }
}
